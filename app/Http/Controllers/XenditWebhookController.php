<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\Xendit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class XenditWebhookController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $token = (string) config('services.xendit.callback_token');

        if ($token === '' || ! hash_equals($token, (string) $request->header('x-callback-token'))) {
            return response()->json(['pesan' => 'Token tidak valid'], 403);
        }

        $qrId = $request->input('data.payment_request_id');

        if (is_string($qrId) && str_starts_with((string) $request->input('event'), 'payment.')) {
            if (! Pesanan::where('xendit_qr_id', $qrId)->exists()) {
                return response()->json(['pesan' => 'Diabaikan']);
            }

            try {
                Pesanan::prosesQrisXendit(Xendit::ambilQris($qrId));
            } catch (\Throwable $e) {
                Log::error('Gagal memproses webhook QRIS Xendit', ['qris' => $qrId, 'pesan' => $e->getMessage()]);

                return response()->json(['pesan' => 'Gagal diproses'], 500);
            }

            return response()->json(['pesan' => 'OK']);
        }

        $id = $request->input('id');

        if (! is_string($id) || ! Pesanan::where('xendit_invoice_id', $id)->exists()) {
            return response()->json(['pesan' => 'Diabaikan']);
        }

        try {
            Pesanan::prosesInvoiceXendit(Xendit::ambilInvoice($id));
        } catch (\Throwable $e) {
            Log::error('Gagal memproses webhook Xendit', ['invoice' => $id, 'pesan' => $e->getMessage()]);

            return response()->json(['pesan' => 'Gagal diproses'], 500);
        }

        return response()->json(['pesan' => 'OK']);
    }
}
