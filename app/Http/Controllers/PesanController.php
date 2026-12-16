<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\Xendit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesanController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'items'   => 'required|array',
            'items.*' => 'nullable|integer|min:0|max:20',
            'cara_bayar' => 'nullable|in:kasir,online',
        ]);

        
        $items = array_filter($request->items);

        if (! $items) {
            return back()->with(['error' => 'Pilih minimal satu menu']);
        }

        $details = Produk::rincian($items);

        if (! $details) {
            return back()->withInput()->with(['error' => 'Ada produk yang sudah tidak tersedia']);
        }

        $member = $request->user('member');
        $meja   = Meja::dariSesi();

        $pesanan = DB::transaction(function () use ($member, $meja, $details) {
            $pesanan = Pesanan::create([
                'member_id' => $member->id,
                'meja_id'   => $meja?->id,
                'sumber'    => 'online',
                'status'    => 'baru',
                'total'     => $details->sum('subtotal'),
            ]);

            $pesanan->buatKode();
            $pesanan->details()->createMany($details->all());

            return $pesanan;
        });

        if ($request->cara_bayar === 'online' && Xendit::aktif()) {
            return BayarController::arahkanKeXendit($pesanan);
        }

        $pesan = $meja
            ? "Pesanan {$pesanan->kode} terkirim dan akan diantar ke Meja {$meja->nomor}. Bayar di kasir, poin masuk setelah pesanan dibayar."
            : "Pesanan {$pesanan->kode} terkirim. Bayar di kasir saat mengambil pesanan, poin masuk setelah pesanan dibayar.";

        return redirect()->route('akun')->with(['success' => $pesan]);
    }
}
