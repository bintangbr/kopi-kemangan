<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\Xendit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminPosController extends Controller
{
    public function index()
    {
        $produks = Produk::where('tersedia', true)->orderBy('kategori')->orderBy('nama')->get();
        $members = Member::orderBy('nama')->get();
        return view('admin.pos.index', compact('produks', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'items'          => 'required|array',
            'items.*'        => 'required|integer|min:1|max:100',
            'member_id'      => 'nullable|exists:members,id',
            'nama_pelanggan' => 'nullable|max:100',
            'metode_bayar'   => ['required', Rule::in(array_keys(Pesanan::METODE_BAYAR))],
            'bayar'          => 'nullable|integer|min:0|max:100000000',
        ], [
            'items.required' => 'Keranjang masih kosong.',
        ]);

        $details = Produk::rincian($request->items);

        if (! $details) {
            return back()->withInput()->with(['error' => 'Ada produk yang sudah tidak tersedia']);
        }

        $total = $details->sum('subtotal');

        if ($request->metode_bayar === 'qris' && Xendit::aktif()) {
            $pesanan = DB::transaction(function () use ($request, $details, $total) {
                $pesanan = Pesanan::create([
                    'member_id'      => $request->member_id,
                    'nama_pelanggan' => $request->nama_pelanggan,
                    'sumber'         => 'kasir',
                    'status'         => 'diproses',
                    'metode_bayar'   => 'qris',
                    'total'          => $total,
                ]);

                $pesanan->buatKode();
                $pesanan->details()->createMany($details->all());

                return $pesanan;
            });

            return AdminQrisController::tampilkan($pesanan);
        }

        $bayar = $request->metode_bayar === 'tunai' ? (int) $request->bayar : $total;

        if ($bayar < $total) {
            return back()->withInput()->with(['error' => 'Uang diterima kurang dari total belanja']);
        }

        $pesanan = DB::transaction(function () use ($request, $details, $total, $bayar) {
            $pesanan = Pesanan::create([
                'member_id'      => $request->member_id,
                'nama_pelanggan' => $request->nama_pelanggan,
                'sumber'         => 'kasir',
                'status'         => 'selesai',
                'metode_bayar'   => $request->metode_bayar,
                'total'          => $total,
                'bayar'          => $bayar,
                'kembalian'      => $bayar - $total,
                'dibayar_at'     => now(),
            ]);

            $pesanan->buatKode();
            $pesanan->details()->createMany($details->all());
            $pesanan->catatPoin();

            return $pesanan;
        });

        return redirect()->route('admin-pesanans.show', $pesanan->id)->with(['success' => 'Pembayaran berhasil']);
    }
}
