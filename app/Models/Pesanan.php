<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pesanan extends Model
{
    use HasFactory;

    // Pilihan bayar di kasir. Pembayaran online tercatat dengan metode 'xendit'
    public const METODE_BAYAR = ['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];

    public const METODE_LABEL = self::METODE_BAYAR + ['xendit' => 'Xendit (Online)'];

    protected $fillable = [
        'kode',
        'member_id',
        'meja_id',
        'nama_pelanggan',
        'sumber',
        'status',
        'metode_bayar',
        'total',
        'bayar',
        'kembalian',
        'poin_didapat',
        'dibayar_at',
        'xendit_invoice_id',
        'xendit_invoice_url',
        'xendit_qr_id',
        'xendit_qr_string',
        'xendit_qr_expired_at',
    ];

    protected function casts(): array
    {
        return ['dibayar_at' => 'datetime', 'xendit_qr_expired_at' => 'datetime'];
    }

    public function sudahDibayar(): bool
    {
        return $this->dibayar_at !== null || $this->status === 'selesai';
    }

    public function bisaDibayarOnline(): bool
    {
        return $this->sumber === 'online' && in_array($this->status, ['baru', 'diproses']) && ! $this->sudahDibayar();
    }

    public static function prosesInvoiceXendit(array $invoice): ?self
    {
        return DB::transaction(function () use ($invoice) {
            $pesanan = self::lockForUpdate()
                ->where('xendit_invoice_id', $invoice['id'] ?? null)
                ->where('kode', $invoice['external_id'] ?? null)
                ->first();

            if (! $pesanan || $pesanan->sudahDibayar() || $pesanan->status === 'batal') {
                return $pesanan;
            }

            $status = $invoice['status'] ?? '';
            $dibayar = (int) ($invoice['paid_amount'] ?? $invoice['amount'] ?? 0);

            if (in_array($status, ['PAID', 'SETTLED']) && $dibayar >= $pesanan->total) {
                $pesanan->update([
                    'status'       => 'diproses',
                    'metode_bayar' => 'xendit',
                    'bayar'        => $pesanan->total,
                    'kembalian'    => 0,
                    'dibayar_at'   => now(),
                ]);
                $pesanan->catatPoin();
            } elseif ($status === 'EXPIRED') {
                $pesanan->update(['xendit_invoice_id' => null, 'xendit_invoice_url' => null]);
            }

            return $pesanan;
        });
    }

    public function qrisAktif(): bool
    {
        return $this->xendit_qr_id !== null && ! $this->sudahDibayar()
            && $this->xendit_qr_expired_at?->isFuture();
    }

    public static function prosesQrisXendit(array $pembayaran): ?self
    {
        return DB::transaction(function () use ($pembayaran) {
            $pesanan = self::lockForUpdate()
                ->where('xendit_qr_id', $pembayaran['payment_request_id'] ?? null)
                ->where('kode', $pembayaran['reference_id'] ?? null)
                ->first();

            if (! $pesanan || $pesanan->sudahDibayar() || $pesanan->status === 'batal') {
                return $pesanan;
            }

            $status = $pembayaran['status'] ?? '';
            $jumlah = (int) ($pembayaran['request_amount'] ?? 0);

            if ($status === 'SUCCEEDED' && $jumlah >= $pesanan->total) {
                $pesanan->update([
                    'status'       => 'selesai',
                    'metode_bayar' => 'qris',
                    'bayar'        => $pesanan->total,
                    'kembalian'    => 0,
                    'dibayar_at'   => now(),
                ]);
                $pesanan->catatPoin();
            } elseif (in_array($status, ['EXPIRED', 'CANCELED', 'FAILED'])) {
                $pesanan->update(['xendit_qr_id' => null, 'xendit_qr_string' => null, 'xendit_qr_expired_at' => null]);
            }

            return $pesanan;
        });
    }

    public function buatKode(): void
    {
        $this->update(['kode' => 'KK-' . now()->format('ymd') . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT)]);
    }

    public function catatPoin(): void
    {
        if (! $this->member_id) {
            return;
        }

        $poin = intdiv($this->total, config('membership.rupiah_per_poin'));

        Transaksi::create([
            'member_id'     => $this->member_id,
            'total_belanja' => $this->total,
            'poin_didapat'  => $poin,
            'keterangan'    => ($this->sumber === 'online' ? 'Online ' : 'POS ') . $this->kode,
        ]);

        Member::where('id', $this->member_id)->increment('poin', $poin);
        $this->update(['poin_didapat' => $poin]);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
