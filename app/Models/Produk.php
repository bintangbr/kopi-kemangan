<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Produk extends Model
{
    use HasFactory;

    public const KATEGORI = ['Kopi', 'Non Kopi', 'Makanan'];

    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'foto',
        'harga',
        'tersedia',
    ];

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    public function gambar(): string
    {
        return $this->thumbnail();
    }

    public function thumbnail(): string
    {
        return $this->fotoUrl() ?? asset('landing/assets/img/produk/' . $this->jenisFoto() . '.jpg');
    }

    public function jenisFoto(): string
    {
        $nama = Str::lower($this->nama);

        $jenis = [
            'matcha-latte' => ['matcha', 'green tea', 'teh hijau'],
            'croissant'    => ['croissant', 'pastry', 'pastri'],
            'roti-coklat'  => ['roti', 'toast', 'brownie', 'kue', 'cake', 'donat'],
            'es-kopi-susu' => ['es ', 'iced', 'kopi susu', 'dingin'],
            'coklat-panas' => ['coklat', 'cokelat', 'chocolate'],
            'cappuccino'   => ['cappuccino', 'latte', 'flat white', 'macchiato', 'mocha'],
            'americano'    => ['americano', 'espresso', 'kopi hitam', 'tubruk', 'v60', 'long black'],
        ];

        foreach ($jenis as $foto => $kataKunci) {
            if (Str::contains($nama, $kataKunci)) {
                return $foto;
            }
        }

        return match ($this->kategori) {
            'Makanan'  => 'croissant',
            'Non Kopi' => 'matcha-latte',
            default    => 'americano',
        };
    }


    public static function rincian(array $items): ?Collection
    {
        $produks = static::where('tersedia', true)->whereIn('id', array_keys($items))->get();

        if ($produks->count() !== count($items)) {
            return null;
        }

        return $produks->toBase()->map(fn (Produk $produk) => [
            'produk_id'   => $produk->id,
            'nama_produk' => $produk->nama,
            'harga'       => $produk->harga,
            'jumlah'      => (int) $items[$produk->id],
            'subtotal'    => $produk->harga * (int) $items[$produk->id],
        ]);
    }

    protected function casts(): array
    {
        return [
            'tersedia' => 'boolean',
        ];
    }
}
