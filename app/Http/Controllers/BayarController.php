<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\Xendit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BayarController extends Controller
{
    // Tombol "Bayar Online" di halaman akun
    public function store(Request $request, Pesanan $pesanan): RedirectResponse
    {
        abort_unless($pesanan->member_id === $request->user('member')->id, 404);

        if (! Xendit::aktif() || ! $pesanan->bisaDibayarOnline()) {
            return redirect()->route('akun')->with(['error' => 'Pesanan ini tidak bisa dibayar online']);
        }

        return self::arahkanKeXendit($pesanan);
    }

    public static function arahkanKeXendit(Pesanan $pesanan): RedirectResponse
    {
        if (! $pesanan->xendit_invoice_url) {
            try {
                $invoice = Xendit::buatInvoice($pesanan);
            } catch (\Throwable $e) {
                Log::error('Gagal membuat invoice Xendit', ['pesanan' => $pesanan->kode, 'pesan' => $e->getMessage()]);

                return redirect()->route('akun')->with(['error' => "Pesanan {$pesanan->kode} tersimpan, tapi link pembayaran online gagal dibuat. Coba lagi atau bayar di kasir."]);
            }

            $pesanan->update([
                'xendit_invoice_id'  => $invoice['id'],
                'xendit_invoice_url' => $invoice['invoice_url'],
            ]);
        }

        return redirect()->away($pesanan->xendit_invoice_url);
    }
}
