<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Penukaran;
use App\Models\Reward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPenukaranController extends Controller
{
    public function index()
    {
        $penukarans = Penukaran::with(['member', 'reward'])->latest()->get();
        return view('admin.penukaran.index', compact('penukarans'));
    }

    public function create()
    {
        $members = Member::orderBy('nama')->get();
        $rewards = Reward::where('stok', '>', 0)->orderBy('poin_dibutuhkan')->get();
        return view('admin.penukaran.create', compact('members', 'rewards'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'reward_id' => 'required|exists:rewards,id',
        ]);

        $member = Member::findOrFail($request->member_id);
        $reward = Reward::findOrFail($request->reward_id);

        if ($reward->stok < 1) {
            return back()->withInput()->with(['error' => 'Stok reward habis']);
        }

        if ($member->poin < $reward->poin_dibutuhkan) {
            return back()->withInput()->with(['error' => 'Poin member tidak cukup']);
        }

        DB::transaction(function () use ($member, $reward) {
            Penukaran::create([
                'member_id'    => $member->id,
                'reward_id'    => $reward->id,
                'poin_dipakai' => $reward->poin_dibutuhkan,
            ]);

            $member->decrement('poin', $reward->poin_dibutuhkan);
            $reward->decrement('stok');
        });

        return redirect()->route('admin-penukarans.index')->with(['success' => 'Poin berhasil ditukar']);
    }
}
