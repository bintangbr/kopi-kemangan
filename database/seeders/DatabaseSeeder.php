<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'     => 'Admin Kopi Kemangan',
            'email'    => 'admin@kopikemangan.test',
            'role'     => 'admin',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name'     => 'Kasir Kopi Kemangan',
            'email'    => 'kasir@kopikemangan.test',
            'role'     => 'kasir',
            'password' => 'password',
        ]);

        $this->call(ProdukSeeder::class);

        Reward::create(['nama' => 'Gratis Es Kopi Susu', 'deskripsi' => 'Satu gelas es kopi susu ukuran reguler', 'poin_dibutuhkan' => 10, 'stok' => 50]);
        Reward::create(['nama' => 'Gratis Croissant', 'deskripsi' => 'Satu buah croissant original', 'poin_dibutuhkan' => 15, 'stok' => 30]);
        Reward::create(['nama' => 'Tumbler Kopi Kemangan', 'deskripsi' => 'Tumbler eksklusif Kopi Kemangan', 'poin_dibutuhkan' => 50, 'stok' => 10]);

        Member::create(['nama' => 'Budi Santoso', 'no_wa' => '081234567801', 'password' => 'password', 'poin' => 12]);
        Member::create(['nama' => 'Siti Aminah', 'no_wa' => '081234567802', 'password' => 'password', 'poin' => 30]);
        Member::create(['nama' => 'Andi Pratama', 'no_wa' => '081234567803', 'password' => 'password', 'poin' => 0]);
    }
}
