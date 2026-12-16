<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\Xendit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class AdminQrisController extends Controller
{
    public static function tampilkan(Pesanan $pesanan): RedirectResponse
    {
        $error = self::buatQris($pesanan);

        return redirect()->route('admin-pesanans.show', $pesanan->id)
            ->with($error ? ['error' => $error] : ['success' => 'QRIS siap, minta pelanggan scan dari aplikasi bank atau e-wallet']);
    }

    public function store(Pesanan $admin_pesanan): RedirectResponse
    {
        if ($admin_pesanan->sudahDibayar() || in_array($admin_pesanan->status, ['selesai', 'batal'])) {
            return back()->with(['error' => 'Pesanan ini sudah ditutup']);
        }

        return self::tampilkan($admin_pesanan);
    }

    public function show(Pesanan $admin_pesanan): JsonResponse
    {
        if ($admin_pesanan->xendit_qr_id && ! $admin_pesanan->sudahDibayar()) {
            try {
                Pesanan::prosesQrisXendit(Xendit::ambilQris($admin_pesanan->xendit_qr_id));
                $admin_pesanan->refresh();
            } catch (\Throwable $e) {
                Log::warning('Gagal cek status QRIS', ['pesanan' => $admin_pesanan->kode, 'pesan' => $e->getMessage()]);
            }
        }

        return response()->json([
            'lunas'       => $admin_pesanan->sudahDibayar(),
            'kedaluwarsa' => ! $admin_pesanan->sudahDibayar() && ! $admin_pesanan->qrisAktif(),
        ]);
    }

    // samdbox
    public function simulasi(Pesanan $admin_pesanan): RedirectResponse
    {
        abort_unless(Xendit::sandbox() && $admin_pesanan->qrisAktif(), 404);

        try {
            Xendit::simulasiQris($admin_pesanan->xendit_qr_id, $admin_pesanan->total);
        } catch (\Throwable $e) {
            Log::warning('Gagal simulasi QRIS', ['pesanan' => $admin_pesanan->kode, 'pesan' => $e->getMessage()]);

            return back()->with(['error' => 'Simulasi pembayaran gagal, coba lagi']);
        }

        return back()->with(['success' => 'Simulasi pembayaran dikirim, tunggu status lunas']);
    }

    private static function buatQris(Pesanan $pesanan): ?string
    {
        if (! Xendit::aktif()) {
            return 'Xendit belum aktif.';
        }

        if ($pesanan->qrisAktif()) {
            return null;
        }

        try {
            $qris = Xendit::buatQris($pesanan);
        } catch (\Throwable $e) {
            Log::error('Gagal membuat QRIS Xendit', ['pesanan' => $pesanan->kode, 'pesan' => $e->getMessage()]);

            return 'QRIS gagal dibuat. klik Buat QRIS lagi ya';
        }

        $pesanan->update([
            'xendit_qr_id'         => $qris['id'],
            'xendit_qr_string'     => $qris['qr_string'],
            'xendit_qr_expired_at' => $qris['expired_at'],
        ]);

        return null;
    }
}
