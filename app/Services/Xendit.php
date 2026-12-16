<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class Xendit
{
    private const URL = 'https://api.xendit.co/v2/invoices';

    private const URL_PEMBAYARAN = 'https://api.xendit.co/v3/payment_requests';

    public const MENIT_QRIS = 15;

    public static function aktif(): bool
    {
        $kunci = (string) config('services.xendit.secret_key');

        return $kunci !== '' && (self::sandbox() || config('services.xendit.izinkan_produksi'));
    }

    public static function sandbox(): bool
    {
        return str_starts_with((string) config('services.xendit.secret_key'), 'xnd_development_');
    }

    public static function buatInvoice(Pesanan $pesanan): array
    {
        $pesanan->loadMissing('details', 'member');

        $data = [
            'external_id'          => $pesanan->kode,
            'amount'               => $pesanan->total,
            'currency'             => 'IDR',
            'description'          => 'Pesanan ' . $pesanan->kode . ' Kopi Kemangan',
            'invoice_duration'     => 86400,
            'success_redirect_url' => route('akun'),
            'failure_redirect_url' => route('akun'),
            'items'                => $pesanan->details->map(fn ($item) => [
                'name'     => $item->nama_produk,
                'quantity' => $item->jumlah,
                'price'    => $item->harga,
            ])->all(),
        ];

        if ($pesanan->member) {
            $data['customer'] = [
                'given_names'   => $pesanan->member->nama,
                'mobile_number' => '+62' . substr($pesanan->member->no_wa, 1),
            ];
        }

        return self::klien()->post(self::URL, $data)->throw()->json();
    }

    public static function ambilInvoice(string $id): array
    {
        return self::klien()->get(self::URL . '/' . urlencode($id))->throw()->json();
    }

    public static function buatQris(Pesanan $pesanan): array
    {
        $kedaluwarsa = now()->addMinutes(self::MENIT_QRIS);

        $data = self::klienPembayaran()->post(self::URL_PEMBAYARAN, [
            'reference_id'       => $pesanan->kode,
            'type'               => 'PAY',
            'country'            => 'ID',
            'currency'           => 'IDR',
            'request_amount'     => $pesanan->total,
            'channel_code'       => 'QRIS',
            'description'        => 'Pesanan ' . $pesanan->kode . ' Kopi Kemangan',
            'channel_properties' => ['expires_at' => $kedaluwarsa->copy()->utc()->format('Y-m-d\TH:i:s\Z')],
        ])->throw()->json();

        $qr = collect($data['actions'] ?? [])->firstWhere('descriptor', 'QR_STRING')['value'] ?? null;

        if (! $qr || empty($data['payment_request_id'])) {
            throw new \RuntimeException('Xendit tidak mengirim QR code');
        }

        return [
            'id'          => $data['payment_request_id'],
            'qr_string'   => $qr,
            'expired_at'  => $kedaluwarsa,
        ];
    }

    public static function ambilQris(string $id): array
    {
        return self::klienPembayaran()->get(self::URL_PEMBAYARAN . '/' . urlencode($id))->throw()->json();
    }

    public static function simulasiQris(string $id, int $jumlah): void
    {
        self::klienPembayaran()->post(self::URL_PEMBAYARAN . '/' . urlencode($id) . '/simulate', ['amount' => $jumlah])->throw();
    }

    private static function klienPembayaran(): PendingRequest
    {
        return self::klien()->withHeaders(['api-version' => '2024-11-11']);
    }

    private static function klien(): PendingRequest
    {
        return Http::withBasicAuth(config('services.xendit.secret_key'), '')
            ->acceptJson()
            ->timeout(15);
    }
}
