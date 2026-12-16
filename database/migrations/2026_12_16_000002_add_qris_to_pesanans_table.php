<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->string('xendit_qr_id')->nullable()->index()->after('xendit_invoice_url');
            $table->text('xendit_qr_string')->nullable()->after('xendit_qr_id');
            $table->timestamp('xendit_qr_expired_at')->nullable()->after('xendit_qr_string');
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['xendit_qr_id', 'xendit_qr_string', 'xendit_qr_expired_at']);
        });
    }
};
