@php
    $member = auth('member')->user();
@endphp

<!-- Offcanvas Area Start -->
<div class="fix-area">
    <div class="offcanvas__info">
        <div class="offcanvas__wrapper">
            <div class="offcanvas__content">
                <div class="offcanvas__top mb-4 d-flex justify-content-between align-items-center">
                    <div class="offcanvas__logo">
                        <a href="{{ route('home') }}" class="heading-font-edensor fs-20 text-dark text-uppercase">Kopi Kemangan</a>
                    </div>
                    <div class="offcanvas__close">
                        <button>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="mobile-menu fix mb-3"></div>
                <div class="offcanvas__contact">
                    <h4>Info Member</h4>
                    <ul>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon">
                                <i class="fal fa-mug-hot"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="{{ route('menu') }}">Pesan menu lewat website</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-cash-register"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="{{ route('menu') }}">Ambil &amp; bayar di kasir</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-star"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="{{ route('home') }}#reward">1 poin tiap belanja Rp {{ number_format(config('membership.rupiah_per_poin'), 0, ',', '.') }}</a>
                            </div>
                        </li>
                        @if ($member)
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-user"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="{{ route('akun') }}" class="d-block">{{ $member->nama }}</a>
                                    <a href="{{ route('akun') }}">{{ number_format($member->poin, 0, ',', '.') }} Poin</a>
                                </div>
                            </li>
                        @endif
                    </ul>
                    <div class="header-button mt-4">
                        @if ($member)
                            <form action="{{ route('keluar') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="theme-btn d-inline-flex text-white justify-content-center align-items-center gap-xxl-2 gap-2 fs-16 rounded-1 fw-500 black-clr overflow-hidden">
                                    Keluar
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('daftar') }}"
                                class="theme-btn d-inline-flex text-white justify-content-center align-items-center gap-xxl-2 gap-2 fs-16 rounded-1 fw-500 black-clr overflow-hidden">
                                Daftar Member
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="offcanvas__overlay"></div>

@php
    $menuUtama = [
        ['Beranda', route('home'), 'home'],
        ['Menu', route('menu'), 'menu'],
        ['Reward', route('home') . '#reward', null],
        $member ? ['Akun Saya', route('akun'), 'akun'] : ['Masuk', route('masuk'), 'masuk'],
    ];
@endphp

<!-- Header Section Start -->
<header id="header-sticky" class="header-1 bg-white header-style03">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <div class="header-left">
                    <div class="logo">
                        <a href="{{ route('home') }}" class="header-logo heading-font-edensor fs-20 text-dark text-uppercase">
                            Kopi Kemangan
                        </a>
                    </div>
                    <div class="line"></div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    @foreach ($menuUtama as [$label, $link, $rute])
                                        <li class="{{ $rute && request()->routeIs($rute) ? 'active' : '' }}">
                                            <a href="{{ $link }}">{{ $label }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="header-right d-flex justify-content-end align-items-center">
                    <div class="header__hamburger d-lg-none d-block my-auto">
                        <div
                            class="sidebar__toggle black-bg d-flex align-items-center justify-content-center w-40px h-40px rounded-circle sidebar__toggle fs-20 text-white">
                            <i class="fa-solid fa-bars"></i>
                        </div>
                    </div>
                </div>
                <div class="d-lg-flex d-none align-items-center gap-xxl-3 gap-3">
                    <a href="{{ $member ? route('akun') : route('daftar') }}"
                        class="theme-btn rounded-pill btn-outline-blak border-black letter-spacing-1 text-uppercase fs-13">
                        {{ $member ? number_format($member->poin, 0, ',', '.') . ' Poin' : 'Daftar Member' }}
                    </a>
                    <button type="button"
                        class="destop-bars black-bg w-40px h-40px rounded-circle d-center sidebar__toggle fs-20 text-white">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>
