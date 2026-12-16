<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class XenditTest extends TestCase
{
    use RefreshDatabase;

    private const INVOICE_URL = 'https://checkout-staging.xendit.co/web/inv-uji';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.xendit.secret_key'     => 'xnd_development_uji',
            'services.xendit.callback_token' => 'token-uji',
        ]);
    }

    // Respons palsu Xendit; status invoice bisa diubah per tes
    private function fakeXendit(string $status = 'PENDING'): void
    {
        Http::fake(function (HttpRequest $request) use ($status) {
            $pesanan = Pesanan::first();
            $invoice = [
                'id'          => 'inv-uji',
                'external_id' => $pesanan->kode,
                'amount'      => $pesanan->total,
                'paid_amount' => $status === 'PAID' ? $pesanan->total : null,
                'status'      => $request->method() === 'POST' ? 'PENDING' : $status,
                'invoice_url' => self::INVOICE_URL,
            ];

            return Http::response($invoice);
        });
    }

    private function pesanOnline(): Member
    {
        $member = Member::create(['nama' => 'Budi', 'no_wa' => '081234567890', 'password' => 'rahasia123']);
        $produk = Produk::create(['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 15000]);

        $this->actingAs($member, 'member')
            ->post(route('pesan.store'), ['items' => [$produk->id => 2], 'cara_bayar' => 'online'])
            ->assertRedirect(self::INVOICE_URL);

        return $member;
    }

    private function webhook(string $token = 'token-uji')
    {
        return $this->postJson(route('xendit.webhook'), ['id' => 'inv-uji', 'status' => 'PAID'], ['x-callback-token' => $token]);
    }

    public function test_bayar_online_membuat_invoice_xendit(): void
    {
        $this->fakeXendit();
        $this->pesanOnline();

        $pesanan = Pesanan::firstOrFail();
        $this->assertSame(['inv-uji', self::INVOICE_URL, 'baru'], [$pesanan->xendit_invoice_id, $pesanan->xendit_invoice_url, $pesanan->status]);
        $this->assertNull($pesanan->dibayar_at);

        Http::assertSent(fn (HttpRequest $request) => $request->method() === 'POST'
            && $request['external_id'] === $pesanan->kode
            && $request['amount'] === 30000
            && $request['customer']['mobile_number'] === '+6281234567890');
    }

    public function test_webhook_dengan_token_salah_ditolak(): void
    {
        $this->fakeXendit('PAID');
        $member = $this->pesanOnline();

        $this->webhook('token-palsu')->assertForbidden();

        $this->assertNull(Pesanan::first()->dibayar_at);
        $this->assertSame(0, $member->fresh()->poin);
    }

    public function test_webhook_lunas_menambah_poin_sekali(): void
    {
        $this->fakeXendit('PAID');
        $member = $this->pesanOnline();

        $this->webhook()->assertOk();
        $this->webhook()->assertOk();

        $pesanan = Pesanan::first();
        $this->assertSame(['diproses', 'xendit'], [$pesanan->status, $pesanan->metode_bayar]);
        $this->assertNotNull($pesanan->dibayar_at);
        $this->assertSame(3, $member->fresh()->poin);
        $this->assertSame(1, Transaksi::count());

        // Kasir tinggal menyelesaikan, poin tidak bertambah lagi dan tidak bisa dibatalkan
        $this->actingAs(User::factory()->create(), 'web');
        $url = route('admin-pesanans.update', $pesanan->id);
        $this->put($url, ['status' => 'batal'])->assertSessionHas('error');
        $this->put($url, ['status' => 'selesai'])->assertSessionHas('success');

        $this->assertSame('selesai', $pesanan->fresh()->status);
        $this->assertSame(3, $member->fresh()->poin);
    }

    public function test_halaman_akun_mengecek_status_pembayaran(): void
    {
        $this->fakeXendit('PAID');
        $member = $this->pesanOnline();

        // Tanpa webhook (misalnya di localhost), status dicek saat member membuka akun
        $this->get(route('akun'))->assertOk()->assertSee('Lunas');
        $this->assertSame(3, $member->fresh()->poin);
    }

    public function test_invoice_kedaluwarsa_bisa_dibayar_ulang(): void
    {
        $this->fakeXendit('EXPIRED');
        $this->pesanOnline();

        $this->webhook()->assertOk();

        $pesanan = Pesanan::first();
        $this->assertNull($pesanan->xendit_invoice_id);
        $this->assertTrue($pesanan->bisaDibayarOnline());

        $this->post(route('bayar', $pesanan->id))->assertRedirect(self::INVOICE_URL);
    }

    public function test_member_lain_tidak_bisa_membayar_pesanan_orang(): void
    {
        $this->fakeXendit();
        $this->pesanOnline();

        $lain = Member::create(['nama' => 'Ani', 'no_wa' => '081234567891', 'password' => 'rahasia123']);

        $this->actingAs($lain, 'member')->post(route('bayar', Pesanan::first()->id))->assertNotFound();
    }

    public function test_kunci_produksi_ditolak_selama_mode_sandbox(): void
    {
        config(['services.xendit.secret_key' => 'xnd_production_contoh']);
        $this->assertFalse(\App\Services\Xendit::aktif());

        config(['services.xendit.izinkan_produksi' => true]);
        $this->assertTrue(\App\Services\Xendit::aktif());
    }

    public function test_menu_menampilkan_tanda_sandbox(): void
    {
        $member = Member::create(['nama' => 'Budi', 'no_wa' => '081234567890', 'password' => 'rahasia123']);
        Produk::create(['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 15000]);

        $this->actingAs($member, 'member')->get(route('menu'))->assertOk()
            ->assertSee('BAYAR ONLINE')->assertSee('Mode sandbox Xendit');
    }

    public function test_tanpa_kunci_xendit_tetap_bayar_di_kasir(): void
    {
        config(['services.xendit.secret_key' => null]);
        Http::fake();

        $member = Member::create(['nama' => 'Budi', 'no_wa' => '081234567890', 'password' => 'rahasia123']);
        $produk = Produk::create(['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 15000]);

        $this->actingAs($member, 'member')
            ->post(route('pesan.store'), ['items' => [$produk->id => 1], 'cara_bayar' => 'online'])
            ->assertRedirect(route('akun'));

        Http::assertNothingSent();
        $this->assertNull(Pesanan::first()->xendit_invoice_id);
    }
}
