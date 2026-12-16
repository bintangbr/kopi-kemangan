@extends('admin.layouts.app')
@section('title', 'Struk ' . $pesanan->kode)
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-pesanans.index') }}">Pesanan</a></li>
                        <li class="breadcrumb-item active">Struk</li>
                    </ol>
                </div>
                <h4 class="page-title">Struk Pesanan</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h4>Kopi Kemangan</h4>
                        <p class="text-muted mb-0">{{ $pesanan->kode }} &middot; {{ $pesanan->created_at->format('d M Y H:i') }}</p>
                        <p class="text-muted mb-0">Pelanggan: {{ $pesanan->member->nama ?? $pesanan->nama_pelanggan ?? 'Umum' }}</p>
                        @if ($pesanan->meja)
                            <h4 class="mt-2 mb-0">Antar ke Meja {{ $pesanan->meja->nomor }}</h4>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pesanan->details as $item)
                                    <tr>
                                        <td>{{ $item->nama_produk }}<br><small class="text-muted">Rp {{ number_format($item->harga, 0, ',', '.') }}</small></td>
                                        <td>{{ $item->jumlah }}</td>
                                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <th colspan="2">Total</th>
                                    <th class="text-end">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</th>
                                </tr>
                                @if ($pesanan->sudahDibayar())
                                <tr>
                                    <td colspan="2">Bayar ({{ \App\Models\Pesanan::METODE_LABEL[$pesanan->metode_bayar] ?? '-' }})</td>
                                    <td class="text-end">Rp {{ number_format($pesanan->bayar, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="2">Kembalian</td>
                                    <td class="text-end">Rp {{ number_format($pesanan->kembalian, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                @if ($pesanan->status !== 'selesai')
                                    <tr>
                                        <td colspan="2">Status</td>
                                        <td class="text-end">{{ ucfirst($pesanan->status) }}{{ $pesanan->sudahDibayar() ? ', sudah dibayar' : '' }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @if ($pesanan->member && $pesanan->sudahDibayar())
                        <p class="text-center">Poin didapat: +{{ $pesanan->poin_didapat }}</p>
                    @endif
                    <p class="text-center text-muted">Terima kasih sudah berkunjung</p>

                    @if ($pesanan->qrisAktif())
                        <div class="d-print-none border-top pt-3 mb-3 text-center" id="bagian-qris"
                            data-status="{{ route('admin-pesanans.qris.status', $pesanan->id) }}">
                            <h4 class="mb-1">Bayar dengan QRIS</h4>
                            <p class="text-muted mb-3">Scan dari aplikasi bank atau e-wallet apa saja</p>
                            <div class="mb-3">{!! \App\Services\KodeQr::svg($pesanan->xendit_qr_string, 280) !!}</div>
                            <h3 class="mb-1">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</h3>
                            <p class="text-muted mb-1">Berlaku sampai pukul {{ $pesanan->xendit_qr_expired_at->timezone(config('app.timezone'))->format('H:i') }}</p>
                            <p class="mb-3" id="status-qris">Menunggu pembayaran...</p>
                            @if (\App\Services\Xendit::sandbox())
                                <form action="{{ route('admin-pesanans.qris.simulasi', $pesanan->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-soft-primary">Simulasi pelanggan bayar (sandbox)</button>
                                </form>
                                <p class="text-muted small mb-0">Mode sandbox: QR ini untuk uji coba, tidak bisa dibayar dengan uang sungguhan.</p>
                            @endif
                        </div>
                    @elseif (! $pesanan->sudahDibayar() && in_array($pesanan->status, ['baru', 'diproses'])
                        && $pesanan->metode_bayar === 'qris' && \App\Services\Xendit::aktif())
                        <div class="d-print-none border-top pt-3 mb-3 text-center">
                            <p class="mb-2">{{ $pesanan->xendit_qr_id ? 'QRIS sudah kedaluwarsa.' : 'QRIS belum dibuat.' }}</p>
                            <form action="{{ route('admin-pesanans.qris', $pesanan->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary">BUAT QRIS</button>
                            </form>
                        </div>
                    @endif

                    @if (in_array($pesanan->status, ['baru', 'diproses']))
                        <div class="d-print-none border-top pt-3 mb-3">
                            <form action="{{ route('admin-pesanans.update', $pesanan->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                @if ($pesanan->sudahDibayar())
                                    <p class="text-center">Sudah dibayar online lewat Xendit. Selesaikan setelah pesanan diserahkan.</p>
                                @else
                                <div class="form-group mb-3">
                                    <label class="form-label">Metode Bayar</label>
                                    <select name="metode_bayar" class="form-select">
                                        @foreach (\App\Models\Pesanan::METODE_BAYAR as $nilai => $label)
                                            <option value="{{ $nilai }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Uang Diterima (Rp, khusus tunai)</label>
                                    <input type="number" name="bayar" min="0" class="form-control" placeholder="Kosongkan jika uang pas">
                                </div>
                                @endif
                                <div class="text-center">
                                    @if ($pesanan->status === 'baru')
                                        <button type="submit" name="status" value="diproses" class="btn btn-warning me-2">PROSES</button>
                                    @endif
                                    @if ($pesanan->sudahDibayar())
                                        <button type="submit" name="status" value="selesai" class="btn btn-primary">SELESAI</button>
                                    @else
                                        <button type="submit" name="status" value="selesai" class="btn btn-primary me-2">SELESAI &amp; DIBAYAR</button>
                                        <button type="submit" name="status" value="batal" class="btn btn-danger">BATALKAN</button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @endif

                    <div class="text-center d-print-none">
                        <button type="button" class="btn btn-primary me-2" onclick="window.print()"><i class="ti ti-printer"></i> CETAK</button>
                        <a href="{{ route('admin-pos.index') }}" class="btn btn-warning">PESANAN BARU</a>
                    </div>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection

@push('scripts')
<script>
    // Cek status QRIS tiap 3 detik, halaman dimuat ulang begitu lunas atau kedaluwarsa
    (function () {
        const bagian = document.getElementById('bagian-qris');
        if (!bagian) return;

        const cek = function () {
            fetch(bagian.dataset.status, { headers: { 'Accept': 'application/json' } })
                .then((res) => res.json())
                .then(function (data) {
                    if (data.lunas || data.kedaluwarsa) {
                        window.location.reload();
                        return;
                    }
                    setTimeout(cek, 3000);
                })
                .catch(() => setTimeout(cek, 5000));
        };

        setTimeout(cek, 3000);
    })();
</script>
@endpush
