<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    private function member(): Member
    {
        return Member::create(['nama' => 'Budi', 'no_wa' => '081234567890', 'password' => 'rahasia123']);
    }

    private function produk(): Produk
    {
        return Produk::create(['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 15000]);
    }

    public function test_halaman_publik_terbuka(): void
    {
        $this->produk();

        foreach (['home', 'menu', 'daftar', 'masuk'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_daftar_member_tidak_bisa_mengisi_poin_sendiri(): void
    {
        $this->post(route('daftar.proses'), [
            'nama' => 'Siti', 'no_wa' => '081111111111', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'poin' => 999,
        ])->assertRedirect(route('akun'));

        $this->assertSame(0, Member::first()->poin);
        $this->assertAuthenticated('member');
        $this->get(route('akun'))->assertOk()->assertSee('Siti');
        $this->get(route('admin-dashboard'))->assertRedirect(route('admin-login'));
    }

    public function test_masuk_dan_keluar(): void
    {
        $this->member();

        $this->post(route('masuk.proses'), ['no_wa' => '081234567890', 'password' => 'salah'])->assertSessionHas('error');
        $this->assertGuest('member');

        $this->post(route('masuk.proses'), ['no_wa' => '081234567890', 'password' => 'rahasia123'])->assertRedirect(route('menu'));
        $this->assertAuthenticated('member');

        $this->post(route('keluar'))->assertRedirect(route('home'));
        $this->assertGuest('member');
    }

    public function test_tamu_tidak_bisa_memesan(): void
    {
        $this->post(route('pesan.store'), ['items' => [1 => 1]])->assertRedirect(route('masuk'));
        $this->get(route('akun'))->assertRedirect(route('masuk'));
        $this->assertSame(0, Pesanan::count());
    }

    public function test_pesanan_online_memberi_poin_sekali_setelah_dibayar(): void
    {
        $member = $this->member();
        $produk = $this->produk();

        $this->actingAs($member, 'member')
            ->post(route('pesan.store'), ['items' => [$produk->id => 2]])
            ->assertRedirect(route('akun'));

        $pesanan = Pesanan::firstOrFail();
        $this->assertSame(['online', 'baru', 30000], [$pesanan->sumber, $pesanan->status, $pesanan->total]);
        $this->assertSame(0, $member->fresh()->poin);
        $this->get(route('akun'))->assertOk()->assertSee('Menunggu bayar')->assertSee('setelah dibayar');

        $this->actingAs(User::factory()->create(), 'web');
        $url = route('admin-pesanans.update', $pesanan->id);

        $this->get(route('admin-pesanans.show', $pesanan->id))->assertOk()->assertSee('SELESAI')->assertSee('Pesanan (1)');
        $this->put($url, ['status' => 'diproses'])->assertSessionHas('success');
        $this->put($url, ['status' => 'selesai', 'metode_bayar' => 'tunai', 'bayar' => 1000])->assertSessionHas('error');
        $this->put($url, ['status' => 'selesai', 'metode_bayar' => 'qris'])->assertSessionHas('success');
        $this->put($url, ['status' => 'selesai', 'metode_bayar' => 'qris'])->assertSessionHas('error');

        $this->assertSame(3, $member->fresh()->poin);
        $this->assertSame(1, Transaksi::count());
    }

    public function test_pesanan_kosong_ditolak(): void
    {
        $produk = $this->produk();

        $this->actingAs($this->member(), 'member')
            ->post(route('pesan.store'), ['items' => [$produk->id => 0]])
            ->assertSessionHas('error');

        $this->assertSame(0, Pesanan::count());
    }
}
