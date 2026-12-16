<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->timestamp('dibayar_at')->nullable()->after('poin_didapat');
            $table->string('xendit_invoice_id')->nullable()->index()->after('dibayar_at');
            $table->text('xendit_invoice_url')->nullable()->after('xendit_invoice_id');
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['dibayar_at', 'xendit_invoice_id', 'xendit_invoice_url']);
        });
    }
};
