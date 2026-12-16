<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('member')->latest()->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $members = Member::orderBy('nama')->get();
        return view('admin.transaksi.create', compact('members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'member_id'     => 'required|exists:members,id',
            'total_belanja' => 'required|integer|min:1000',
            'keterangan'    => 'nullable|max:255',
        ]);

        $poin = intdiv($request->total_belanja, config('membership.rupiah_per_poin'));

        DB::transaction(function () use ($request, $poin) {
            Transaksi::create([
                'member_id'     => $request->member_id,
                'total_belanja' => $request->total_belanja,
                'poin_didapat'  => $poin,
                'keterangan'    => $request->keterangan,
            ]);

            Member::where('id', $request->member_id)->increment('poin', $poin);
        });

        return redirect()->route('admin-transaksis.index')->with(['success' => "Transaksi dicatat, member mendapat {$poin} poin"]);
    }
}
