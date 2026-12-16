@extends('landing.layouts.app')
@section('title', 'Akun Saya')
@section('content')

    @include('landing.layouts.breadcrumb', ['judul' => 'Akun Saya'])

    <!--- Shop Section -->
    <section class="shop-section position-relative z-1 fix section-padding">
        <div class="container">
            @include('landing.layouts.notifikasi')

            <div class="row g-4">
                <div class="col-lg-9">
                    <div class="table-cart-inner p-xxl-4 p-xl-4 p-3">
                        <div class="table-responsive">
                            <table class="table m-0 align-middle table-borderless">
                                <thead>
                                    <tr>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Pesanan</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Total</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Status</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Poin</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Waktu</div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pesanans as $item)
                                        <tr class="border overflow-hidden rounded">
                                            <td class="p-3">
                                                <h5 class="text-black fw-500 mb-1">{{ $item->kode }}{{ $item->meja ? ' · Meja ' . $item->meja->nomor : '' }}</h5>
                                                <p class="fs-15 mb-0">{{ $item->details->map(fn ($detail) => $detail->jumlah . 'x ' . $detail->nama_produk)->implode(', ') }}</p>
                                            </td>
                                            <td class="p-3">
                                                <h5 class="text-dark fw-500 text-nowrap">Rp {{ number_format($item->total, 0, ',', '.') }}</h5>
                                            </td>
                                            <td class="p-3">
                                                <h5 class="text-black fw-500">{{ ucfirst($item->status) }}</h5>
                                                @if ($item->sudahDibayar())
                                                    <span class="fs-14 text-nowrap">Lunas &middot; {{ \App\Models\Pesanan::METODE_LABEL[$item->metode_bayar] ?? '-' }}</span>
                                                @elseif ($item->bisaDibayarOnline())
                                                    <span class="fs-14 d-block text-nowrap mb-2">Belum dibayar</span>
                                                    @if (\App\Services\Xendit::aktif())
                                                        <form action="{{ route('bayar', $item->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="theme-btn theme-btn-coffee btn-dark-common rounded-pill py-2 px-3 fs-14 text-nowrap">Bayar Online</button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="p-3">
                                                @if ($item->sudahDibayar())
                                                    <h5 class="text-dark fw-500 text-nowrap">+{{ $item->poin_didapat }}</h5>
                                                @elseif ($item->status === 'batal')
                                                    <span class="fs-15">-</span>
                                                @else
                                                    <h5 class="text-black fw-500 text-nowrap">+{{ intdiv($item->total, config('membership.rupiah_per_poin')) }}</h5>
                                                    <span class="fs-14 text-nowrap">setelah dibayar</span>
                                                @endif
                                            </td>
                                            <td class="p-3">
                                                <span class="fs-16 text-nowrap">{{ $item->created_at->format('d M Y H:i') }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="border overflow-hidden rounded">
                                            <td colspan="5" class="p-3 text-center">Belum ada pesanan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex align-items-center gap-4 mt-4">
                            <h6 class="text-black">Bayar online atau di kasir, poin masuk setelah dibayar{{ \App\Services\Xendit::aktif() && \App\Services\Xendit::sandbox() ? ' (Xendit mode sandbox)' : '' }}</h6>
                            <a href="{{ route('menu') }}" class="theme-btn theme-btn-coffee btn-dark-common rounded-pill py-3 px-4">
                                Pesan Menu
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="d-flex flex-column gap-3">
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay=".4s">
                            <h5 class="border-bottom pb-2 mb-3">Profil Saya</h5>
                            <div class="d-flex flex-column gap-2 mb-3">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="fs-16 text-color">Nama</span>
                                    <span class="fs-16 text-black fw-medium text-end">{{ $member->nama }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="fs-16 text-color">No. WA</span>
                                    <span class="fs-16 text-black fw-medium">{{ $member->no_wa }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="fs-16 text-color">Poin</span>
                                    <span class="fs-16 text-black fw-medium">{{ number_format($member->poin, 0, ',', '.') }}</span>
                                </div>
                                @if ($poinMenunggu > 0)
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <span class="fs-16 text-color">Menunggu bayar</span>
                                        <span class="fs-16 text-black fw-medium">+{{ $poinMenunggu }}</span>
                                    </div>
                                @endif
                            </div>
                            <form action="{{ route('keluar') }}" method="POST">
                                @csrf
                                <button type="submit" class="theme-btn justify-content-center w-100 btn-outline-blak rounded-pill">
                                    Keluar
                                </button>
                            </form>
                        </div>
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay=".6s">
                            <h5 class="border-bottom pb-2 mb-3">Reward (tukar di kasir)</h5>
                            <div class="d-flex flex-column gap-2">
                                @forelse ($rewards as $item)
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <span class="fs-16 text-color">{{ $item->nama }}</span>
                                        <span class="fs-16 text-black fw-medium text-nowrap">{{ $item->poin_dibutuhkan }} poin</span>
                                    </div>
                                    <span class="fs-14 {{ $member->poin >= $item->poin_dibutuhkan ? 'text-dark fw-medium' : 'text-color' }}">
                                        {{ $member->poin >= $item->poin_dibutuhkan ? 'Bisa ditukar' : 'Kurang ' . ($item->poin_dibutuhkan - $member->poin) . ' poin' }}
                                    </span>
                                @empty
                                    <span class="fs-16 text-color">Reward belum tersedia</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
