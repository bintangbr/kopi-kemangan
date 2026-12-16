<footer class="footer-section position-relative fix black-bg z-1">
    <img src="{{ asset('landing/assets/img/home-4/footer4-left.png') }}" alt="img"
        class="position-absolute start-0 top-0 mt-5 pt-5 float-bob-y z-n1 d-lg-block d-none">
    <img src="{{ asset('landing/assets/img/home-4/footer4-right.png') }}" alt="img"
        class="position-absolute end-0 top-0 pt-100 mt-40 mx-5 float-bob-y z-n1">
    <div class="container">
        <div class="footer-widget-wrapper pb-80">
            <div class="d-flex align-items-center justify-content-between gap-3 pb-100">
                <img src="{{ asset('landing/assets/img/home-4/f-lin-dot.png') }}" alt="img" class="w-100 d-xl-block d-none">
                <a href="{{ route('home') }}" class="heading-font-edensor fs-30 text-white text-uppercase text-nowrap">
                    Kopi Kemangan
                </a>
                <img src="{{ asset('landing/assets/img/home-4/f-lin-dot.png') }}" alt="img" class="w-100 d-xl-block d-none">
            </div>
            <div class="row g-4">
                <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="single-footer-widget py-0">
                        <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Menu
                        </h5>
                        <ul class="important-link d-grid gap-sm-2 gap-1">
                            <li><a href="{{ route('home') }}" class="text-white opacity-75 fw-light link-effect">Beranda</a></li>
                            <li><a href="{{ route('menu') }}" class="text-white opacity-75 fw-light link-effect">Daftar Menu</a></li>
                            <li><a href="{{ route('home') }}#reward" class="text-white opacity-75 fw-light link-effect">Reward</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".4s">
                    <div class="single-footer-widget py-0">
                        <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Member
                        </h5>
                        <ul class="important-link d-grid gap-sm-2 gap-1">
                            @auth('member')
                                <li><a href="{{ route('akun') }}" class="text-white opacity-75 fw-light link-effect">Akun Saya</a></li>
                                <li><a href="{{ route('menu') }}" class="text-white opacity-75 fw-light link-effect">Pesan Menu</a></li>
                            @else
                                <li><a href="{{ route('daftar') }}" class="text-white opacity-75 fw-light link-effect">Daftar Member</a></li>
                                <li><a href="{{ route('masuk') }}" class="text-white opacity-75 fw-light link-effect">Masuk</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                    <div class="single-footer-widget py-0">
                        <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Cara Pesan
                        </h5>
                        <div class="footer-content">
                            <p class="fs-16 white-clr opacity-75 mb-xl-3 mb-2">
                                Pilih menu di website, lalu ambil dan bayar pesananmu di kasir.
                            </p>
                            <h5 class="text-white mb-lg-3 mb-2">Tunai · QRIS · Transfer</h5>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".7s">
                    <div class="single-footer-widget py-0">
                        <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Poin Member
                        </h5>
                        <p class="fs-16 white-clr opacity-75 mb-xl-3 mb-2">
                            Setiap belanja Rp {{ number_format(config('membership.rupiah_per_poin'), 0, ',', '.') }}
                            mendapat 1 poin yang bisa ditukar dengan reward.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div
                class="d-flex align-items-center justify-content-sm-between justify-content-center flex-wrap gap-2 fs-16 text-center">
                <p class="fs-16 text4-clr">Copyright &copy; {{ date('Y') }} <a href="{{ route('home') }}" class="theme-clr">Kopi Kemangan</a></p>
                <div class="d-flex align-items-center flex-wrap gap-lg-4 gap-sm-3 gap-2">
                    <a href="{{ route('menu') }}" class="fs-16 text3-clr link-effect heading-font-afasad">Daftar Menu</a>
                    <a href="{{ route('home') }}#reward" class="fs-16 text3-clr link-effect heading-font-afasad">Reward Member</a>
                    <a href="{{ asset('landing/assets/img/produk/KREDIT-FOTO.txt') }}" target="_blank" rel="noopener" class="fs-16 text3-clr link-effect heading-font-afasad">Kredit Foto</a>
                </div>
            </div>
        </div>
    </div>
</footer>
