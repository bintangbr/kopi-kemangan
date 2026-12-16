<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Penukaran;
use App\Models\Transaksi;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalMember     = Member::count();
        $totalPoin       = Member::sum('poin');
        $transaksiHariIni = Transaksi::whereDate('created_at', today())->count();
        $totalPenukaran  = Penukaran::count();

        $transaksis = Transaksi::with('member')->latest()->take(5)->get();
        $penukarans = Penukaran::with(['member', 'reward'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMember',
            'totalPoin',
            'transaksiHariIni',
            'totalPenukaran',
            'transaksis',
            'penukarans'
        ));
    }
}
