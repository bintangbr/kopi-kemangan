<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Reward;
use App\Services\Xendit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AkunController extends Controller
{
    public function index(Request $request)
    {
        $member   = $request->user('member');
        $this->cekPembayaranXendit($member->id);
        $member->refresh(); // poin bisa bertambah setelah pembayaran online dicek
        $pesanans = Pesanan::with('details', 'meja')->where('member_id', $member->id)->latest('id')->take(10)->get();
        $poinMenunggu = Pesanan::where('member_id', $member->id)->whereIn('status', ['baru', 'diproses'])->whereNull('dibayar_at')->get()
            ->sum(fn ($pesanan) => intdiv($pesanan->total, config('membership.rupiah_per_poin')));
        $rewards  = Reward::where('stok', '>', 0)->orderBy('poin_dibutuhkan')->get();
        return view('landing.akun', compact('member', 'pesanans', 'poinMenunggu', 'rewards'));
    }

    private function cekPembayaranXendit(int $memberId): void
    {
        if (! Xendit::aktif()) {
            return;
        }

        $menunggu = Pesanan::where('member_id', $memberId)
            ->whereNotNull('xendit_invoice_id')
            ->whereNull('dibayar_at')
            ->whereIn('status', ['baru', 'diproses'])
            ->latest('id')->take(5)->pluck('xendit_invoice_id');

        foreach ($menunggu as $id) {
            try {
                Pesanan::prosesInvoiceXendit(Xendit::ambilInvoice($id));
            } catch (\Throwable $e) {
                Log::warning('Gagal cek invoice Xendit', ['invoice' => $id, 'pesan' => $e->getMessage()]);
            }
        }
    }
}
