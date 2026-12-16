<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->nullable()->unique();
            // Kosong = pembeli bukan member
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->string('nama_pelanggan')->nullable();
            $table->string('sumber')->default('kasir');   // kasir | online (landing, menyusul)
            $table->string('status')->default('selesai'); // baru | diproses | selesai | batal
            $table->string('metode_bayar')->nullable();   // tunai | qris | transfer
            $table->unsignedInteger('total');
            $table->unsignedInteger('bayar')->default(0);
            $table->unsignedInteger('kembalian')->default(0);
            $table->unsignedInteger('poin_didapat')->default(0);
            $table->timestamps();
        });

        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('produks')->nullOnDelete();
            // Nama dan harga disalin agar riwayat tidak berubah saat produk diedit
            $table->string('nama_produk');
            $table->unsignedInteger('harga');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanans');
        Schema::dropIfExists('pesanans');
    }
};
