<div class="col-xl-7 col-lg-6">
    <div class="ps-xl-4 d-flex flex-column gap-lg-4 gap-3">
        <div class="card-effect contact-office-item d-flex align-items-sm-center align-items-start wow fadeInUp"
            data-wow-delay="0.3s">
            <div class="thumb w-100">
                <img src="{{ asset('landing/assets/img/inner/contact-office2.png') }}" alt="img" class="w-100">
            </div>
            <div class="content py-2 px-2">
                <h4 class="text-black fw-semibold mb-1">Pesan Lewat Website</h4>
                <p class="fs-16 mb-md-3 mb-2">Pilih menu favoritmu tanpa antre, lalu ambil dan bayar di kasir.</p>
                <a href="{{ route('menu') }}"
                    class="text-black fs-18 fw-semibold text-decoration-underline d-block mb-1">
                    Lihat daftar menu
                </a>
            </div>
        </div>
        <div class="card-effect contact-office-item d-flex align-items-sm-center align-items-start wow fadeInUp"
            data-wow-delay="0.5s">
            <div class="thumb w-100">
                <img src="{{ asset('landing/assets/img/inner/contact-office3.png') }}" alt="img" class="w-100">
            </div>
            <div class="content py-2 px-2">
                <h4 class="text-black fw-semibold mb-1">Kumpulkan Poin</h4>
                <p class="fs-16 mb-md-3 mb-2">
                    Setiap belanja Rp {{ number_format(config('membership.rupiah_per_poin'), 0, ',', '.') }}
                    mendapat 1 poin yang bisa ditukar dengan reward di kasir.
                </p>
                <a href="{{ route('home') }}#reward"
                    class="text-black fs-18 fw-semibold text-decoration-underline d-block mb-1">
                    Lihat reward
                </a>
            </div>
        </div>
    </div>
</div>
