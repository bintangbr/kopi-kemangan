<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FotoProdukTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create(), 'web');
    }

    private function dataProduk(array $tambahan = []): array
    {
        return ['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 15000, 'tersedia' => 1] + $tambahan;
    }

    public function test_foto_diunggah_dipotong_persegi_dan_tampil_di_semua_halaman(): void
    {
        $this->post(route('admin-produks.store'), $this->dataProduk(['foto' => UploadedFile::fake()->image('americano.png', 800, 500)]))
            ->assertRedirect(route('admin-produks.index'));

        $produk = Produk::firstOrFail();
        Storage::disk('public')->assertExists($produk->foto);

        [$lebar, $tinggi] = getimagesizefromstring(Storage::disk('public')->get($produk->foto));
        $this->assertSame([600, 600], [$lebar, $tinggi]);

        $url = $produk->fotoUrl();
        $this->get(route('admin-produks.index'))->assertSee($url);
        $this->get(route('admin-pos.index'))->assertSee($url);
        $this->get(route('menu'))->assertSee($url);
        $this->get(route('home'))->assertSee($url);
    }

    public function test_ganti_dan_hapus_foto_menghapus_file_lama(): void
    {
        $this->post(route('admin-produks.store'), $this->dataProduk(['foto' => UploadedFile::fake()->image('a.jpg', 300, 300)]));
        $produk = Produk::firstOrFail();
        $fotoLama = $produk->foto;

        $this->put(route('admin-produks.update', $produk->id), $this->dataProduk(['foto' => UploadedFile::fake()->image('b.jpg', 300, 300)]));
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($produk->fresh()->foto);

        $this->put(route('admin-produks.update', $produk->id), $this->dataProduk(['hapus_foto' => 1]));
        $this->assertNull($produk->fresh()->foto);
    }

    public function test_bukan_gambar_ditolak(): void
    {
        $this->post(route('admin-produks.store'), $this->dataProduk(['foto' => UploadedFile::fake()->create('virus.pdf', 10, 'application/pdf')]))
            ->assertSessionHasErrors('foto');

        $this->assertSame(0, Produk::count());
    }

    public function test_produk_tanpa_foto_tetap_pakai_gambar_template(): void
    {
        $produk = Produk::create($this->dataProduk());

        $this->assertStringContainsString('landing/assets/img/produk/americano.jpg', $produk->thumbnail());
        $this->assertNull($produk->fotoUrl());
    }

    public function test_foto_bawaan_sesuai_jenis_produk(): void
    {
        $harapan = [
            'Americano'             => 'americano',
            'Cappuccino'            => 'cappuccino',
            'Es Kopi Susu Kemangan' => 'es-kopi-susu',
            'Matcha Latte'          => 'matcha-latte',
            'Coklat Panas'          => 'coklat-panas',
            'Croissant Original'    => 'croissant',
            'Roti Bakar Coklat'     => 'roti-coklat',
        ];

        foreach ($harapan as $nama => $foto) {
            $produk = new Produk(['nama' => $nama, 'kategori' => 'Kopi']);
            $this->assertSame($foto, $produk->jenisFoto(), $nama);
            $this->assertFileExists(public_path('landing/assets/img/produk/' . $foto . '.jpg'));
        }
    }
}
