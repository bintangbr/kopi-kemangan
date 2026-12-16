<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\FotoProduk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::orderBy('kategori')->orderBy('nama')->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'      => 'required|min:3',
            'kategori'  => ['required', Rule::in(Produk::KATEGORI)],
            'deskripsi' => 'nullable|max:255',
            'harga'     => 'required|integer|min:500|max:10000000',
            'tersedia'  => 'required|boolean',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus JPG, PNG, atau WebP.',
            'foto.max'   => 'Ukuran foto maksimal 4 MB.',
        ]);

        Produk::create([
            'nama'      => $request->nama,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
            'tersedia'  => $request->tersedia,
            'foto'      => $request->hasFile('foto') ? FotoProduk::simpan($request->file('foto')) : null,
        ]);

        return redirect()->route('admin-produks.index')->with(['success' => 'Data Berhasil Dibuat']);
    }

    public function edit(Produk $admin_produk)
    {
        return view('admin.produk.edit', ['produk' => $admin_produk]);
    }

    public function update(Request $request, Produk $admin_produk): RedirectResponse
    {
        $request->validate([
            'nama'      => 'required|min:3',
            'kategori'  => ['required', Rule::in(Produk::KATEGORI)],
            'deskripsi' => 'nullable|max:255',
            'harga'     => 'required|integer|min:500|max:10000000',
            'tersedia'  => 'required|boolean',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus JPG, PNG, atau WebP.',
            'foto.max'   => 'Ukuran foto maksimal 4 MB.',
        ]);

        $data = [
            'nama'      => $request->nama,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
            'tersedia'  => $request->tersedia,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = FotoProduk::simpan($request->file('foto'));
            FotoProduk::hapus($admin_produk->foto);
        } elseif ($request->boolean('hapus_foto')) {
            $data['foto'] = null;
            FotoProduk::hapus($admin_produk->foto);
        }

        $admin_produk->update($data);

        return redirect()->route('admin-produks.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(Produk $admin_produk): RedirectResponse
    {
        $admin_produk->delete();
        FotoProduk::hapus($admin_produk->foto);

        return redirect()->route('admin-produks.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
