<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMejaController extends Controller
{
    public function index()
    {
        $mejas = Meja::withCount('pesanans')->orderByRaw('LENGTH(nomor), nomor')->get();
        return view('admin.meja.index', compact('mejas'));
    }

    public function create()
    {
        return view('admin.meja.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nomor' => 'required|max:20|unique:mejas,nomor',
        ]);

        Meja::create([
            'nomor' => $request->nomor,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()->route('admin-mejas.index')->with(['success' => 'Data Berhasil Dibuat']);
    }

    public function show(Meja $admin_meja)
    {
        return view('admin.meja.show', ['meja' => $admin_meja]);
    }

    public function edit(Meja $admin_meja)
    {
        return view('admin.meja.edit', ['meja' => $admin_meja]);
    }

    public function update(Request $request, Meja $admin_meja): RedirectResponse
    {
        $request->validate([
            'nomor' => ['required', 'max:20', Rule::unique('mejas', 'nomor')->ignore($admin_meja->id)],
        ]);

        $data = [
            'nomor' => $request->nomor,
            'aktif' => $request->boolean('aktif'),
        ];

        
        if ($request->boolean('ganti_kode')) {
            $data['kode'] = Meja::kodeBaru();
        }

        $admin_meja->update($data);

        return redirect()->route('admin-mejas.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(Meja $admin_meja): RedirectResponse
    {
        $admin_meja->delete();

        return redirect()->route('admin-mejas.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
