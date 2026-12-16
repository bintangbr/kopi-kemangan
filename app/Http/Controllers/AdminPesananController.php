<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\Xendit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminPesananController extends Controller
{
    public function index()
    {
        $pesanans        = Pesanan::with('member', 'meja')->latest('id')->get();
        $penjualanHariIni = Pesanan::where('status', 'selesai')->whereDate('created_at', today())->sum('total');
        return view('admin.pesanan.index', compact('pesanans', 'penjualanHariIni'));
    }

    public function show(Pesanan $admin_pesanan)
    {
        $admin_pesanan->load(['member', 'details']);
        return view('admin.pesanan.show', ['pesanan' => $admin_pesanan]);
    }

    public function update(Request $request, Pesanan $admin_pesanan): RedirectResponse
    {
        $request->validate([
            'status'       => 'required|in:diproses,selesai,batal',
            'metode_bayar' => ['nullable', Rule::in(array_keys(Pesanan::METODE_BAYAR))],
            'bayar'        => 'nullable|integer|min:0|max:100000000',
        ]);

        if ($request->status === 'selesai' && $request->metode_bayar === 'qris' && Xendit::aktif()
            && ! $admin_pesanan->sudahDibayar() && ! in_array($admin_pesanan->status, ['selesai', 'batal'])) {
            return AdminQrisController::tampilkan($admin_pesanan);
        }

        $error = DB::transaction(function () use ($request, $admin_pesanan) {

        $pesanan = Pesanan::lockForUpdate()->findOrFail($admin_pesanan->id);

            if (in_array($pesanan->status, ['selesai', 'batal'])) {
                return 'Pesanan ini sudah ditutup';
            }

            if ($pesanan->sudahDibayar()) {
                if ($request->status === 'batal') {
                    return 'Pesanan sudah dibayar online. Lakukan refund lewat dashboard Xendit terlebih dahulu';
                }

                $pesanan->update(['status' => $request->status]);
                return null;
            }

            if ($request->status === 'selesai' && ! $request->filled('metode_bayar')) {
                return 'Pilih metode bayar';
            }

            if ($request->status !== 'selesai') {
                $pesanan->update(['status' => $request->status]);
                return null;
            }

            $bayar = $request->metode_bayar === 'tunai' && $request->filled('bayar') ? (int) $request->bayar : $pesanan->total;

            if ($bayar < $pesanan->total) {
                return 'Uang diterima kurang dari total belanja';
            }

            $pesanan->update([
                'status'       => 'selesai',
                'metode_bayar' => $request->metode_bayar,
                'bayar'        => $bayar,
                'kembalian'    => $bayar - $pesanan->total,
                'dibayar_at'   => now(),
            ]);
            $pesanan->catatPoin();

            return null;
        });

        return back()->with($error ? ['error' => $error] : ['success' => 'Status pesanan diubah']);
    }
}
