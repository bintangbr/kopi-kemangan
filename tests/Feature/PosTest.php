<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosTest extends TestCase
{
    use RefreshDatabase;

    private function produk(array $data = []): Produk
    {
        return Produk::create($data + ['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 15000]);
    }

    public function test_belanja_member_disimpan_dan_menambah_poin(): void
    {
        $this->actingAs(User::factory()->create());
        $produk = $this->produk();
        $member = Member::create(['nama' => 'Budi', 'no_wa' => '081234567890', 'password' => 'rahasia123']);

        $this->post(route('admin-pos.store'), [
            'items' => [$produk->id => 3], 'member_id' => $member->id, 'metode_bayar' => 'tunai', 'bayar' => 50000,
        ])->assertRedirect(route('admin-pesanans.show', Pesanan::first()->id));

        $this->assertDatabaseHas('pesanans', ['total' => 45000, 'kembalian' => 5000, 'poin_didapat' => 4]);
        $this->assertDatabaseHas('detail_pesanans', ['nama_produk' => 'Americano', 'jumlah' => 3, 'subtotal' => 45000]);
        $this->assertSame(4, $member->fresh()->poin);
        $this->assertSame(1, Transaksi::count());

        $this->get(route('admin-pesanans.show', Pesanan::first()->id))->assertOk()->assertSee('Americano');
        $this->get(route('admin-pesanans.index'))->assertOk()->assertSee(Pesanan::first()->kode);
    }

    public function test_bukan_member_dengan_qris_dibayar_pas(): void
    {
        $this->actingAs(User::factory()->create());
        $produk = $this->produk();

        $this->post(route('admin-pos.store'), ['items' => [$produk->id => 1], 'metode_bayar' => 'qris']);

        $this->assertDatabaseHas('pesanans', ['member_id' => null, 'bayar' => 15000, 'poin_didapat' => 0]);
        $this->assertSame(0, Transaksi::count());
    }

    public function test_pesanan_tidak_valid_ditolak(): void
    {
        $this->actingAs(User::factory()->create());
        $produk = $this->produk();
        $habis = $this->produk(['nama' => 'Latte', 'tersedia' => false]);

        $this->post(route('admin-pos.store'), ['items' => [$produk->id => 1], 'metode_bayar' => 'tunai', 'bayar' => 1000])
            ->assertSessionHas('error');
        $this->post(route('admin-pos.store'), ['items' => [$habis->id => 1], 'metode_bayar' => 'qris'])
            ->assertSessionHas('error');
        $this->post(route('admin-pos.store'), ['metode_bayar' => 'qris'])->assertSessionHasErrors('items');
        $this->post(route('admin-pos.store'), ['items' => [$produk->id => -2], 'metode_bayar' => 'qris'])
            ->assertSessionHasErrors('items.' . $produk->id);

        $this->assertSame(0, Pesanan::count());
    }

    public function test_crud_produk(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['nama' => 'Latte', 'kategori' => 'Kopi', 'harga' => 20000, 'tersedia' => 1];

        $this->get(route('admin-produks.create'))->assertOk();
        $this->post(route('admin-produks.store'), $data)->assertRedirect(route('admin-produks.index'));
        $produk = Produk::firstOrFail();

        $this->get(route('admin-produks.edit', $produk->id))->assertOk();
        $this->put(route('admin-produks.update', $produk->id), ['tersedia' => 0] + $data)->assertSessionHasNoErrors();
        $this->assertFalse($produk->fresh()->tersedia);

        $this->get(route('admin-produks.index'))->assertOk()->assertSee('Latte');
        $this->delete(route('admin-produks.destroy', $produk->id));
        $this->assertSame(0, Produk::count());
    }

    public function test_tamu_tidak_bisa_membuka_kasir(): void
    {
        $this->get(route('admin-pos.index'))->assertRedirect(route('admin-login'));
    }
}
