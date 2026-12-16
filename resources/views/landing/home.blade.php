@extends('landing.layouts.app')
@section('content')

    <!-- Hero section start -->
    <section class="hero-section position-relative fix hero-style4">
        <div class="container container-1520 p-0">
            <div class="hero-content4 d-flex flex-md-nowrap flex-wrap align-items-end z-1 position-relative">
                <div class="col-lg-8">
                    <h1 class="heading-font-edensor mb-xl-4 mb-3 fw-medium text-uppercase wow fadeInUp"
                        data-wow-delay="0.5s">Secangkir Kopi, Sejuta Cerita
                    </h1>
                    <div class="thumb-hero4 wow fadeInDown" data-wow-delay="0.7s">
                        <div class="thumb">
                            <img src="{{ asset('landing/assets/img/home-4/hero-thum4.png') }}" alt="img">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="content">
                        <div class="mb-30 pb-3">
                            <p class="fs-18 text-dark heading-font-afasad mb-xl-4 mb-lg-3 mb-2 wow fadeInUp"
                                data-wow-delay="0.2s">Pesan kopi favoritmu lewat website, ambil di kasir,
                                dan kumpulkan poin di setiap pembelian.</p>
                            <a href="{{ route('menu') }}" class="theme-btn theme-btn-coffee btn-dark-common rounded-pill py-3 px-4 wow fadeInUp"
                                data-wow-delay="0.3s">
                                PESAN SEKARANG
                            </a>
                        </div>
                        <div class="d-flex flex-md-column flex-md-nowrap flex-wrap gap-lg-4 gap-md-3 gap-2">
                            @foreach ([['Lihat', 'Daftar Menu', route('menu')], ['Gabung', 'Jadi Member', auth('member')->check() ? route('akun') : route('daftar')], ['Tukar', 'Poin Reward', route('home') . '#reward'], ['Ambil &', 'Bayar di Kasir', route('menu')]] as [$baris1, $baris2, $link])
                                <div class="d-flex w-md-100 w-100 align-items-center gap-2 justify-content-between bg-black py-xxl-4 py-xl-3 py-2 px-xl-4 px-3 rounded-2 wow fadeInUp"
                                    data-wow-delay="0.{{ $loop->iteration + 2 }}s">
                                    <h3 class="heading-font-edensor text-white">
                                        <a href="{{ $link }}" class="heading-font-edensor link-effect text-white fw-normal"
                                            style="letter-spacing: 1px;">
                                            {{ $baris1 }} <br> {{ $baris2 }}
                                        </a>
                                    </h3>
                                    <a href="{{ $link }}" class="w-44px standar-icon h-44px rounded-1 d-center bg-gray">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-4/hero4-shae-left.png') }}" alt="img"
            class="position-absolute top-0 shape start-0 z-n1 d-md-block d-none">
        <img src="{{ asset('landing/assets/img/home-4/hero4-shae-right.png') }}" alt="img"
            class="position-absolute top-0 shape end-0 z-n1 float-bob-y">
    </section>

    <!-- About section start -->
    <section class="about-section section-bg2 section-padding">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.5s">
                    <div class="about-thumb4 w-100 card-effect wow fadeInRight">
                        <img src="{{ asset('landing/assets/img/home-4/about-thumb1.png') }}" alt="img" class="w-100">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content-wrap">
                        <div class="section-title-style4 text-center mx-auto mb-40 pb-xl-1">
                            <h5 class="heading-font-afasad text-uppercase fw-normal mb-xl-4 mb-sm-3 mb-3 pb-xxl-2 text-dark"
                                style="letter-spacing: 2px;">Selamat datang di Kopi Kemangan</h5>
                            <h2 class="wow fadeInUp mb-xl-4 mb-lg-3 mb-2 heading-font-edensor max-w-520 mx-auto fw-medium text-dark fs-30 lh-1 text-uppercase"
                                data-wow-delay=".3s">
                                Ngopi Santai, <br> Kumpulkan <br> Poinnya
                            </h2>
                            <p class="fs-20 heading-font-afasad max-w-520 mx-auto mb-30 pb-2 wow fadeInDown"
                                data-wow-delay=".4s">
                                Daftar member cukup dengan nomor WhatsApp. Setiap belanja menambah poin
                                yang bisa ditukar dengan minuman, makanan, atau merchandise.
                            </p>
                            <div class="max-w-440 mx-auto d-flex align-items-center justify-content-between gap-3 max-w-520 mx-auto mb-30 pb-xl-3 wow fadeInDown"
                                data-wow-delay=".5s">
                                <div>
                                    <h2 class="d-flex align-items-center justify-content-center gap-1">
                                        <span class="count heading-font-edensor text-dark">{{ $jumlahMenu }}</span>
                                    </h2>
                                    <p class="fs-18 heading-font-afasad text-dark text-center">
                                        Pilihan Menu <br> Tersedia
                                    </p>
                                </div>
                                <span
                                    style="width: 1px; height: 100px; display: block; background-color: rgb(17, 17, 17, 0.5);"></span>
                                <div>
                                    <h2 class="d-flex align-items-center justify-content-center gap-1">
                                        <span class="count heading-font-edensor text-dark">{{ $jumlahMember }}</span>
                                    </h2>
                                    <p class="fs-18 heading-font-afasad text-dark text-center">
                                        Member <br> Terdaftar
                                    </p>
                                </div>
                            </div>
                            <a href="{{ auth('member')->check() ? route('menu') : route('daftar') }}"
                                class="theme-btn theme-btn-coffee btn-dark-common py-lg-3 py-2 px-lg-5 px-4 rounded-pill">
                                {{ auth('member')->check() ? 'Pesan Menu' : 'Daftar Member' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reward section start -->
    <section id="reward" class="choose-us-section z-1 position-relative section-padding">
        <div class="text-center choose-coffe-cup position-absolute d-xl-block d-none">
            <img src="{{ asset('landing/assets/img/home-4/choose-coffee.png') }}" alt="img" class="choose-coffee">
        </div>
        <div class="container pt-xl-5 mt-xl-5">
            <div class="row g-4 mt-xl-4">
                <div class="col-lg-5">
                    <div class="section-title-style4 mx-auto mb-40 pb-xl-1">
                        <h5 class="heading-font-afasad text-uppercase fw-normal mb-xl-4 mb-sm-3 mb-3 pb-xxl-2 text-dark wow fadeInUp"
                            style="letter-spacing: 2px;" data-wow-delay="0.4s">Reward Member</h5>
                        <h2 class="wow fadeInUp mb-30 pb-xxl-2 heading-font-edensor max-w-480 fw-medium text-dark fs-30 lh-1 text-uppercase"
                            data-wow-delay=".3s">
                            Tukar Poinmu di Kasir
                        </h2>
                        <a href="{{ auth('member')->check() ? route('akun') : route('daftar') }}"
                            class="theme-btn py-lg-3 py-2 px-lg-5 px-4 btn-outline-blak rounded-pill wow fadeInUp"
                            data-wow-delay="0.5s">
                            {{ auth('member')->check() ? 'Lihat Poin Saya' : 'Daftar Member' }}
                        </a>
                    </div>
                </div>
                <div class="col-lg-7 ps-30">
                    <div class="row g-0">
                        @php
                            // Reward dari database, sisanya diisi keuntungan member agar tetap 6 kotak seperti template
                            $kartuReward = $rewards
                                ->map(fn ($item) => ['nama' => $item->nama, 'keterangan' => 'Tukar dengan ' . $item->poin_dibutuhkan . ' poin di kasir.'])
                                ->concat([
                                    ['nama' => 'Daftar Gratis', 'keterangan' => 'Cukup nomor WhatsApp dan password, tanpa biaya.'],
                                    ['nama' => 'Poin Setiap Belanja', 'keterangan' => 'Belanja Rp ' . number_format(config('membership.rupiah_per_poin'), 0, ',', '.') . ' mendapat 1 poin.'],
                                    ['nama' => 'Pesan Lewat Website', 'keterangan' => 'Pilih menu dari rumah, ambil dan bayar di kasir.'],
                                    ['nama' => 'Riwayat Pesanan', 'keterangan' => 'Pantau status pesanan dan poin di halaman akun.'],
                                    ['nama' => 'Bayar Fleksibel', 'keterangan' => 'Tunai, QRIS, atau transfer di kasir.'],
                                    ['nama' => 'Akun Aman', 'keterangan' => 'Masuk dengan password milikmu sendiri.'],
                                ])
                                ->take(6);
                            $barisTerakhir = (int) ceil($kartuReward->count() / 2);
                        @endphp
                        @foreach ($kartuReward as $item)
                            @php $baris = (int) ceil($loop->iteration / 2); @endphp
                            <div class="col-sm-6">
                                <div class="choose-items {{ $baris < $barisTerakhir ? 'pb-40' : '' }} {{ $loop->even ? 'ps-40' : '' }} {{ $baris > 1 ? 'pt-40' : '' }} {{ $baris === 1 ? 'border-top-0' : '' }} border-end-0 {{ $loop->odd ? 'border-start-0' : '' }} border-bottom-0">
                                    <div class="icon d-center rounded-circle w-48px h-48px mb-xl-3 mb-2">
                                        <img src="{{ asset('landing/assets/img/icons/choo-percentage-badge.png') }}" alt="icon">
                                    </div>
                                    <h4 class="mb-lg-2 mb-1"><a href="{{ auth('member')->check() ? route('akun') : route('daftar') }}"
                                            class="text-dark heading-font-afasad">{{ $item['nama'] }}</a></h4>
                                    <p class="fs-20 text-dark heading-font-afasad max-w-270">
                                        {{ $item['keterangan'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('landing/assets/img/home-4/choose-shapel.png') }}" alt="img"
            class="position-absolute bottom-0 start-0 z-n1 d-xl-block d-none">
    </section>

    <!-- Text Slide start -->
    <section class="text-slider-section">
        <div class="sponsor-text-slide2 swiper">
            <div class="swiper-wrapper">
                @foreach ([1, 2, 3, 1, 2, 3, 1, 2, 3] as $nomor)
                    <div class="swiper-slide w-fit">
                        <div class="text-slide-item rounded-3">
                            <img src="{{ asset('landing/assets/img/home-4/text-shop' . $nomor . '.png') }}" alt="img">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Table Menu Book section start -->
    <section class="table-menu-book-section pt-100 pb-100">
        <div class="container">
            <div class="section-title-style4 mx-auto mb-40 pb-xl-1 text-center">
                <h5 class="heading-font-afasad text-uppercase fw-normal mb-xl-4 mb-sm-3 mb-3 pb-xxl-2 text-dark"
                    style="letter-spacing: 2px;">Menu Favorit</h5>
                <h2 class="wow fadeInUp heading-font-edensor max-w-520 mx-auto fw-medium text-dark fs-30 lh-1 text-uppercase"
                    data-wow-delay=".3s">
                    Racikan Terbaik Kami.
                </h2>
            </div>
            <div class="d-flex flex-column">
                @foreach ($produks as $item)
                    <div class="table-menu-items {{ $loop->first ? 'active' : '' }} position-relative overflow-hidden wow fadeInUp"
                        data-wow-delay=".3s">
                        <div
                            class="d-flex flex-wrap align-items-center justify-content-between gap-lg-3 gap-2 table-menu-inner">
                            <h2 class="heading-font-edensor text-dark"><a href="{{ route('menu') }}" class="fw-medium">{{ $item->nama }}</a></h2>
                            <div class="d-flex align-items-center gap-xxl-5 gap-xl-4 gap-3">
                                <img src="{{ asset('landing/assets/img/home-4/slash.png') }}" alt="img">
                                <h2 class="heading-font-edensor fw-medium lh-1 text-dark">Rp {{ number_format($item->harga, 0, ',', '.') }}</h2>
                            </div>
                            <a href="{{ route('menu') }}"
                                class="theme-btn py-lg-3 py-2 px-lg-5 px-4 btn-outline-blak rounded-pill">
                                Pesan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Special Coffe section start -->
    <section class="special-coffe-section fix section-padding">
        <div class="container container-1520">
            <div class="row g-4">
                <div class="col-xxl-8">
                    <div class="section-title-style4 mx-auto mb-40 pb-xl-2 text-center">
                        <h2 class="wow fadeInUp heading-font-edensor fw-medium text-dark fs-30 lh-1 text-capitalize"
                            data-wow-delay=".4s">
                            Menu Kopi Kemangan
                        </h2>
                    </div>
                    @php $kolomMenu = $menuSpesial->chunk(max((int) ceil($menuSpesial->count() / 2), 1)); @endphp
                    <div class="special-coffe-wrapper d-flex flex-md-nowrap flex-wrap gap-3">
                        @foreach ($kolomMenu as $kolom)
                            @if (! $loop->first)
                                <div class="h-100 d-lg-flex d-none flex-column align-items-center gap-4">
                                    <span style="width: 1px; height: 150px; display: block; background-color: #D9D9D9;"></span>
                                    <div class="coffe-lin">
                                        <img src="{{ asset('landing/assets/img/home-4/coffe-lin.png') }}" alt="img">
                                    </div>
                                    <span style="width: 1px; height: 150px; display: block; background-color: #D9D9D9;"></span>
                                </div>
                            @endif
                            <div class="special-coffe-inner w-100 d-flex flex-column gap-3">
                                @foreach ($kolom as $item)
                                    <div class="special-coffe-item d-flex align-items-sm-center gap-2 wow fadeInDown"
                                        data-wow-delay="0.1s">
                                        <img width="50" height="50" src="{{ $item->gambar() }}" alt="img"
                                            class="rounded-circle">
                                        <div class="menu-special-item w-100">
                                            <div
                                                class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                                <a href="{{ route('menu') }}" class="text-dark fw-semibold heading-font-edensor text-uppercase min-w-230">{{ $item->nama }}</a>
                                                <span class="line w-100"></span>
                                                <h4 class="text-dark heading-font-edensor text-nowrap">Rp {{ number_format($item->harga, 0, ',', '.') }}</h4>
                                            </div>
                                            <p class="fs-14 text-black heading-font-afasad">{{ $item->deskripsi }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4 d-xxl-block d-none">
                    <div class="thumb w-100 wow fadeInLeft" data-wow-delay="0.6s">
                        <img src="{{ asset('landing/assets/img/home-4/special-coffe-thumb.png') }}" alt="img" class="w-100">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brand Eat section start -->
    <section class="brand-eat-section fix">
        <div class="container-fluid p-0">
            <div class="row g-0">
                @foreach (['Kopi', 'Non Kopi', 'Makanan', 'Reward Member'] as $judulKartu)
                    <div class="col-lg-3 col-sm-6">
                        <div class="brand-eat-item position-relative z-1 card-effect overflow-hidden">
                            <div class="thumb">
                                <img src="{{ asset('landing/assets/img/home-4/brand-eat' . $loop->iteration . '.jpg') }}" alt="img" class="w-100">
                            </div>
                            <div class="content py-xl-4 py-3 px-2 text-center z-1 position-absolute bottom-0 start-0 w-100">
                                <h3 class="heading-font-edensor text-white fw-medium"><a href="{{ $loop->last ? route('home') . '#reward' : route('menu') }}"
                                        class="heading-font-edensor text-white">{{ $judulKartu }}</a></h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
