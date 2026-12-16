@extends('landing.layouts.app')
@section('title', 'Menu')
@section('content')

    @include('landing.layouts.breadcrumb', ['judul' => 'Daftar Menu'])

    <!-- Menu List section start -->
    <section class="populars-section position-relative section-padding fix wow fadeInDown" data-wow-delay=".4s">
        <div class="container">
            @include('landing.layouts.notifikasi')
            @include('landing.layouts.info-meja')

            <form action="{{ route('pesan.store') }}" method="POST" id="form-pesan">
                @csrf
                @forelse ($produks->groupBy('kategori') as $kategori => $items)
                    <div class="section-title-style4 mx-auto mb-30 {{ $loop->first ? '' : 'pt-40' }} text-center">
                        <h2 class="heading-font-edensor fw-medium text-dark fs-30 lh-1 text-capitalize">{{ $kategori }}</h2>
                    </div>
                    <div class="row g-3">
                        @foreach ($items as $item)
                            <div class="col-lg-6 col-md-6 col-xxl-4">
                                <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                                    data-wow-delay="0.3s">
                                    <div class="cont">
                                        <h6 class="mb-lg-1 mb-1">{{ $item->nama }}</h6>
                                        <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">{{ $item->deskripsi }}</p>
                                        <h6 class="text-dark fs-16 fw-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</h6>
                                        @auth('member')
                                            <input type="hidden" name="items[{{ $item->id }}]" class="jumlah-pesan"
                                                data-harga="{{ $item->harga }}" value="{{ old('items.' . $item->id, 0) }}">
                                            <p class="fs-15 mb-0 mt-1 info-jumlah d-none">
                                                Dipesan: <span class="angka-jumlah">0</span> &middot;
                                                <a href="javascript:void(0)" class="link-effect kurangi-pesan">Kurangi</a>
                                            </p>
                                        @endauth
                                    </div>
                                    <div class="thumb rounded-2 position-relative w-90px h-90px">
                                        <img width="90" height="90" src="{{ $item->thumbnail() }}" alt="{{ $item->nama }}" class="rounded-2">
                                        @auth('member')
                                            <a href="javascript:void(0)" aria-label="Tambah {{ $item->nama }}"
                                                class="tambah-pesan w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center text-dark fs-14">
                                                <i class="fa-solid fa-plus"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('masuk') }}" aria-label="Masuk untuk memesan"
                                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center text-dark fs-14">
                                                <i class="fa-solid fa-plus"></i>
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <p class="fs-18 text-dark text-center">Menu belum tersedia.</p>
                @endforelse

                <div class="text-center pt-40">
                    @auth('member')
                        <h3 class="heading-font-edensor text-dark mb-3">Total: <span id="total-pesan">Rp 0</span></h3>
                        @php $mejaAktif = \App\Models\Meja::dariSesi(); @endphp
                        @if ($mejaAktif)
                            <p class="fs-16 text-dark mb-3">Diantar ke Meja {{ $mejaAktif->nomor }}</p>
                        @endif
                        @if (\App\Services\Xendit::aktif())
                            <button type="submit" name="cara_bayar" value="online"
                                class="tombol-pesan theme-btn theme-btn-coffee btn-dark-common rounded-pill py-3 px-5 me-2 mb-2">
                                BAYAR ONLINE
                            </button>
                            <button type="submit" name="cara_bayar" value="kasir"
                                class="tombol-pesan theme-btn py-3 px-5 btn-outline-blak rounded-pill mb-2">
                                BAYAR DI KASIR
                            </button>
                            <p class="fs-16 mt-3">Bayar online lewat QRIS, e-wallet, atau virtual account (Xendit), atau bayar di kasir saat pesanan diambil.</p>
                            @if (\App\Services\Xendit::sandbox())
                                <p class="fs-14 text-dark">Mode sandbox Xendit: pembayaran hanya simulasi, tidak ada uang sungguhan.</p>
                            @endif
                        @else
                            <button type="submit" name="cara_bayar" value="kasir"
                                class="tombol-pesan theme-btn theme-btn-coffee btn-dark-common rounded-pill py-3 px-5">
                                PESAN SEKARANG
                            </button>
                            <p class="fs-16 mt-3">Pembayaran dilakukan di kasir saat pesanan diambil.</p>
                        @endif
                    @else
                        <p class="fs-18 text-dark mb-3">Masuk sebagai member untuk memesan.</p>
                        <a href="{{ route('masuk') }}" class="theme-btn theme-btn-coffee btn-dark-common rounded-pill py-3 px-5 me-2">MASUK</a>
                        <a href="{{ route('daftar') }}" class="theme-btn py-3 px-5 btn-outline-blak rounded-pill">DAFTAR</a>
                    @endauth
                </div>
            </form>
        </div>
    </section>

@endsection

@auth('member')
@push('scripts')
<script>
    function hitungPesanan() {
        let total = 0;
        document.querySelectorAll('.most-popular-card').forEach(function (kartu) {
            const input = kartu.querySelector('.jumlah-pesan');
            const jumlah = Math.max(Number(input.value), 0);
            total += Number(input.dataset.harga) * jumlah;
            kartu.querySelector('.angka-jumlah').textContent = jumlah;
            kartu.querySelector('.info-jumlah').classList.toggle('d-none', jumlah === 0);
        });
        document.getElementById('total-pesan').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.querySelectorAll('.tombol-pesan').forEach((tombol) => tombol.disabled = total === 0);
    }

    function ubahJumlah(tombol, selisih) {
        const input = tombol.closest('.most-popular-card').querySelector('.jumlah-pesan');
        input.value = Math.min(Math.max(Number(input.value) + selisih, 0), 20);
        hitungPesanan();
    }

    document.querySelectorAll('.tambah-pesan').forEach((tombol) => tombol.addEventListener('click', () => ubahJumlah(tombol, 1)));
    document.querySelectorAll('.kurangi-pesan').forEach((tombol) => tombol.addEventListener('click', () => ubahJumlah(tombol, -1)));
    document.getElementById('form-pesan').addEventListener('submit', function () {
        // Dimatikan setelah data form terkirim, supaya nilai cara_bayar tetap ikut
        setTimeout(() => document.querySelectorAll('.tombol-pesan').forEach((tombol) => tombol.disabled = true), 0);
    });
    hitungPesanan();
</script>
@endpush
@endauth
