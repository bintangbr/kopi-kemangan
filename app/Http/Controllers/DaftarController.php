<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DaftarController extends Controller
{
    public function index()
    {
        return view('landing.daftar');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'     => 'required|min:3|max:100',
            'no_wa'    => 'required|regex:/^08[0-9]{8,12}$/|unique:members,no_wa',
            'password' => 'required|min:6|confirmed',
        ]);

        $member = Member::create($request->only('nama', 'no_wa', 'password'));

        Auth::guard('member')->login($member);
        $request->session()->regenerate();

        if (session('meja_id')) {
            return redirect()->route('menu')->with(['success' => 'Pendaftaran berhasil, silakan pilih menu']);
        }

        return redirect()->route('akun')->with(['success' => 'Pendaftaran berhasil, selamat bergabung!']);
    }
}
