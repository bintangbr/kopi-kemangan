<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            ['Es Kopi Susu Kemangan', 'Kopi', 18000],
            ['Americano', 'Kopi', 15000],
            ['Cappuccino', 'Kopi', 22000],
            ['Matcha Latte', 'Non Kopi', 23000],
            ['Coklat Panas', 'Non Kopi', 20000],
            ['Croissant Original', 'Makanan', 17000],
            ['Roti Bakar Coklat', 'Makanan', 15000],
        ];

        foreach ($produks as [$nama, $kategori, $harga]) {
            Produk::firstOrCreate(['nama' => $nama], ['kategori' => $kategori, 'harga' => $harga]);
        }
    }
}
