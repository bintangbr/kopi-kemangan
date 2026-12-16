<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class MenuController extends Controller
{
    public function index()
    {
        $produks = Produk::where('tersedia', true)->orderBy('kategori')->orderBy('nama')->get();
        return view('landing.menu', compact('produks'));
    }
}
