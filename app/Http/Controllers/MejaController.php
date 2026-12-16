<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MejaController extends Controller
{
    public function show(Request $request, string $kode): RedirectResponse
    {
        $meja = Meja::where('kode', $kode)->where('aktif', true)->first();

        if (! $meja) {
            return redirect()->route('home')->with(['error' => 'QR meja tidak dikenali atau sudah tidak berlaku. Silakan hubungi kasir.']);
        }

        $request->session()->put('meja_id', $meja->id);

        if (! auth('member')->check()) {
            return redirect()->route('masuk')->with(['success' => "Kamu di Meja {$meja->nomor}. Masuk atau daftar member dulu untuk memesan."]);
        }

        return redirect()->route('menu')->with(['success' => "Kamu memesan dari Meja {$meja->nomor}. Pesanan akan diantar ke meja."]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('meja_id');

        return redirect()->route('menu');
    }
}
