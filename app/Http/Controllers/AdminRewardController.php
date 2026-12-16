<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminRewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::latest()->get();
        return view('admin.reward.index', compact('rewards'));
    }

    public function create()
    {
        return view('admin.reward.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'            => 'required|min:3',
            'deskripsi'       => 'nullable|max:255',
            'poin_dibutuhkan' => 'required|integer|min:1',
            'stok'            => 'required|integer|min:0',
        ]);

        Reward::create([
            'nama'            => $request->nama,
            'deskripsi'       => $request->deskripsi,
            'poin_dibutuhkan' => $request->poin_dibutuhkan,
            'stok'            => $request->stok,
        ]);

        return redirect()->route('admin-rewards.index')->with(['success' => 'Data Berhasil Dibuat']);
    }

    public function edit(Reward $admin_reward)
    {
        return view('admin.reward.edit', ['reward' => $admin_reward]);
    }

    public function update(Request $request, Reward $admin_reward): RedirectResponse
    {
        $request->validate([
            'nama'            => 'required|min:3',
            'deskripsi'       => 'nullable|max:255',
            'poin_dibutuhkan' => 'required|integer|min:1',
            'stok'            => 'required|integer|min:0',
        ]);

        $admin_reward->update([
            'nama'            => $request->nama,
            'deskripsi'       => $request->deskripsi,
            'poin_dibutuhkan' => $request->poin_dibutuhkan,
            'stok'            => $request->stok,
        ]);

        return redirect()->route('admin-rewards.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(Reward $admin_reward): RedirectResponse
    {
        $admin_reward->delete();

        return redirect()->route('admin-rewards.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
