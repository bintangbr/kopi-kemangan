<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class QrisTest extends TestCase
{
    use RefreshDatabase;

    private string $statusXendit = 'REQUIRES_ACTION';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.xendit.secret_key'     => 'xnd_development_uji',
            'services.xendit.callback_token' => 'token-uji',
        ]);

        // Respons palsu Payment Request API Xendit
        Http::fake(function (HttpRequest $request) {
            $pesanan = Pesanan::first();

            if (str_ends_with($request->url(), '/simulate')) {
                return Http::response(['status' => 'PENDING']);
            }

            return Http::response([
                'payment_request_id' => 'pr-uji',
                'reference_id'       => $pesanan->kode,
                'request_amount'     => $pesanan->total,
                'channel_code'       => 'QRIS',
                'status'             => $request->method() === 'POST' ? 'REQUIRES_ACTION' : $this->statusXendit,
                'actions'            => [['type' => 'PRESENT_TO_CUSTOMER', 'descriptor' => 'QR_STRING', 'value' => '00020101021226QRIS-UJI']],
            ]);
        });

        $this->actingAs(User::factory()->create(['role' => 'kasir']), 'web');
    }

    private function bayarQrisDiKasir(?Member $member = null): Pesanan
    {
        $produk = Produk::create(['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 25000]);

        $this->post(route('admin-pos.store'), [
            'items'        => [$produk->id => 2],
            'member_id'    => $member?->id,
            'metode_bayar' => 'qris',
        ])->assertRedirect(route('admin-pesanans.show', Pesanan::firstOrFail()->id));

        return Pesanan::firstOrFail();
    }

    public function test_kasir_qris_menampilkan_qr_dan_belum_lunas(): void
    {
        $pesanan = $this->bayarQrisDiKasir();

        $this->assertSame('pr-uji', $pesanan->xendit_qr_id);
        $this->assertFalse($pesanan->sudahDibayar());
        $this->assertSame('diproses', $pesanan->status);

        Http::assertSent(fn (HttpRequest $r) => $r->url() === 'https://api.xendit.co/v3/payment_requests'
            && $r['channel_code'] === 'QRIS' && $r['request_amount'] === 50000 && $r->hasHeader('api-version', '2024-11-11'));

        $this->get(route('admin-pesanans.show', $pesanan->id))
            ->assertSee('Bayar dengan QRIS')
            ->assertSee('<svg', false)
            ->assertSee('Simulasi pelanggan bayar');

        $this->getJson(route('admin-pesanans.qris.status', $pesanan->id))->assertJson(['lunas' => false]);
    }

    public function test_qris_lunas_otomatis_dan_poin_masuk_sekali(): void
    {
        $member = Member::create(['nama' => 'Budi', 'no_wa' => '081234567890', 'password' => 'rahasia123']);
        $pesanan = $this->bayarQrisDiKasir($member);
        $this->assertSame(0, $member->fresh()->poin);

        $this->post(route('admin-pesanans.qris.simulasi', $pesanan->id))->assertSessionHas('success');
        Http::assertSent(fn (HttpRequest $r) => str_ends_with($r->url(), '/pr-uji/simulate') && $r['amount'] === 50000);

        $this->statusXendit = 'SUCCEEDED';
        $this->getJson(route('admin-pesanans.qris.status', $pesanan->id))->assertJson(['lunas' => true]);

        // Webhook datang belakangan: poin tidak dobel
        $this->postJson(route('xendit.webhook'), ['event' => 'payment.capture', 'data' => ['payment_request_id' => 'pr-uji', 'status' => 'SUCCEEDED']],
            ['x-callback-token' => 'token-uji'])->assertOk();

        $pesanan->refresh();
        $this->assertSame('selesai', $pesanan->status);
        $this->assertSame('qris', $pesanan->metode_bayar);
        $this->assertNotNull($pesanan->dibayar_at);
        $this->assertSame(5, $member->fresh()->poin);
    }

    public function test_webhook_qris_tanpa_token_ditolak(): void
    {
        $pesanan = $this->bayarQrisDiKasir();
        $this->statusXendit = 'SUCCEEDED';

        $this->postJson(route('xendit.webhook'), ['event' => 'payment.capture', 'data' => ['payment_request_id' => 'pr-uji']])->assertForbidden();
        $this->assertFalse($pesanan->fresh()->sudahDibayar());

        $this->postJson(route('xendit.webhook'), ['event' => 'payment.capture', 'data' => ['payment_request_id' => 'pr-uji']],
            ['x-callback-token' => 'token-uji'])->assertOk();
        $this->assertTrue($pesanan->fresh()->sudahDibayar());
    }

    public function test_qris_kedaluwarsa_bisa_dibuat_ulang(): void
    {
        $pesanan = $this->bayarQrisDiKasir();

        $this->statusXendit = 'EXPIRED';
        $this->getJson(route('admin-pesanans.qris.status', $pesanan->id))->assertJson(['lunas' => false, 'kedaluwarsa' => true]);
        $this->assertNull($pesanan->fresh()->xendit_qr_id);

        $this->get(route('admin-pesanans.show', $pesanan->id))->assertSee('BUAT QRIS');
        $this->post(route('admin-pesanans.qris', $pesanan->id))->assertRedirect(route('admin-pesanans.show', $pesanan->id));
        $this->assertSame('pr-uji', $pesanan->fresh()->xendit_qr_id);
    }

    public function test_pesanan_online_dibayar_qris_di_kasir(): void
    {
        $produk = Produk::create(['nama' => 'Latte', 'kategori' => 'Kopi', 'harga' => 20000]);
        $pesanan = Pesanan::create(['sumber' => 'online', 'status' => 'baru', 'total' => 20000]);
        $pesanan->buatKode();
        $pesanan->details()->create(['produk_id' => $produk->id, 'nama_produk' => 'Latte', 'harga' => 20000, 'jumlah' => 1, 'subtotal' => 20000]);

        $this->put(route('admin-pesanans.update', $pesanan->id), ['status' => 'selesai', 'metode_bayar' => 'qris'])
            ->assertRedirect(route('admin-pesanans.show', $pesanan->id));

        $pesanan->refresh();
        $this->assertSame('pr-uji', $pesanan->xendit_qr_id);
        $this->assertFalse($pesanan->sudahDibayar());
    }

    public function test_tanpa_xendit_qris_tetap_manual(): void
    {
        config(['services.xendit.secret_key' => '']);

        $pesanan = $this->bayarQrisDiKasir();

        $this->assertTrue($pesanan->sudahDibayar());
        $this->assertNull($pesanan->xendit_qr_id);
        Http::assertNothingSent();
    }
}
