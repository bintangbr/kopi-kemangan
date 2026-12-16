<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Produk;
use App\Models\Reward;

class HomeController extends Controller
{
    public function index()
    {
        $produks      = Produk::where('tersedia', true)->orderBy('id')->take(4)->get();
        $menuSpesial  = Produk::where('tersedia', true)->orderBy('kategori')->orderBy('nama')->take(10)->get();
        $rewards      = Reward::where('stok', '>', 0)->orderBy('poin_dibutuhkan')->take(6)->get();
        $jumlahMenu   = Produk::where('tersedia', true)->count();
        $jumlahMember = Member::count();

        return view('landing.home', compact('produks', 'menuSpesial', 'rewards', 'jumlahMenu', 'jumlahMember'));
    }
}
