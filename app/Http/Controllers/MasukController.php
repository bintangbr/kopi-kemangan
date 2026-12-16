<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasukController extends Controller
{
    public function index()
    {
        return view('landing.masuk');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'no_wa'    => 'required',
            'password' => 'required',
        ]);

        if (! Auth::guard('member')->attempt($data)) {
            return back()->withInput($request->only('no_wa'))->with(['error' => 'No. WhatsApp atau password salah']);
        }

        $request->session()->regenerate();

        return redirect()->route('menu')->with(['success' => 'Berhasil masuk, silakan pilih menu']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('member')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
