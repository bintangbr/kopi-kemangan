<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mejas', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 20)->unique();
            // Kode acak di dalam QR, supaya nomor meja tidak bisa ditebak dari luar kafe
            $table->string('kode', 40)->unique();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::table('pesanans', function (Blueprint $table) {
            $table->foreignId('meja_id')->nullable()->after('member_id')->constrained('mejas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('meja_id');
        });

        Schema::dropIfExists('mejas');
    }
};
