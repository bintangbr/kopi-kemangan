<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\Member;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MejaTest extends TestCase
{
    use RefreshDatabase;

    private function member(): Member
    {
        return Member::create(['nama' => 'Budi', 'no_wa' => '081234567890', 'password' => 'rahasia123']);
    }

    public function test_admin_membuat_meja_dan_mencetak_qr(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->post(route('admin-mejas.store'), ['nomor' => '5', 'aktif' => '1'])->assertRedirect(route('admin-mejas.index'));
        $this->post(route('admin-mejas.store'), ['nomor' => '5'])->assertSessionHasErrors('nomor');

        $meja = Meja::firstOrFail();
        $this->assertSame(24, strlen($meja->kode));

        $this->get(route('admin-mejas.index'))->assertOk()->assertSee('Meja 5');
        $this->get(route('admin-mejas.show', $meja->id))->assertOk()->assertSee('<svg', false)->assertSee($meja->url());
    }

    public function test_scan_qr_lalu_masuk_dan_pesan_dari_meja(): void
    {
        $meja = Meja::create(['nomor' => '7']);
        $produk = Produk::create(['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 15000]);
        $this->member();

        // Tamu scan QR: diminta masuk dulu
        $this->get($meja->url())->assertRedirect(route('masuk'));
        $this->get(route('masuk'))->assertSee('Meja 7');

        // Setelah masuk langsung ke menu, meja masih tersimpan
        $this->post(route('masuk.proses'), ['no_wa' => '081234567890', 'password' => 'rahasia123'])->assertRedirect(route('menu'));
        $this->get(route('menu'))->assertSee('Diantar ke Meja 7');

        $this->post(route('pesan.store'), ['items' => [$produk->id => 1]])->assertRedirect(route('akun'));

        $pesanan = Pesanan::firstOrFail();
        $this->assertSame($meja->id, $pesanan->meja_id);

        $this->get(route('akun'))->assertSee('Meja 7');

        $this->actingAs(User::factory()->create(), 'web');
        $this->get(route('admin-pesanans.index'))->assertSee('Meja 7');
        $this->get(route('admin-pesanans.show', $pesanan->id))->assertSee('Antar ke Meja 7');
    }

    public function test_qr_nonaktif_atau_salah_ditolak(): void
    {
        $meja = Meja::create(['nomor' => '3', 'aktif' => false]);

        $this->get($meja->url())->assertRedirect(route('home'))->assertSessionMissing('meja_id');
        $this->get(route('meja', 'kode-asal'))->assertRedirect(route('home'))->assertSessionMissing('meja_id');
    }

    public function test_qr_lama_tidak_berlaku_setelah_diganti(): void
    {
        $meja = Meja::create(['nomor' => '2']);
        $urlLama = $meja->url();

        $this->actingAs(User::factory()->create(), 'web')
            ->put(route('admin-mejas.update', $meja->id), ['nomor' => '2', 'aktif' => '1', 'ganti_kode' => '1']);

        $this->get($urlLama)->assertRedirect(route('home'));
        $this->get($meja->fresh()->url())->assertRedirect(route('masuk'));
    }

    public function test_batal_pesan_dari_meja(): void
    {
        $meja = Meja::create(['nomor' => '4']);
        $produk = Produk::create(['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 15000]);

        $this->actingAs($this->member(), 'member');
        $this->get($meja->url())->assertRedirect(route('menu'));
        $this->post(route('meja.lepas'))->assertRedirect(route('menu'));

        $this->post(route('pesan.store'), ['items' => [$produk->id => 1]]);
        $this->assertNull(Pesanan::firstOrFail()->meja_id);
    }
}
