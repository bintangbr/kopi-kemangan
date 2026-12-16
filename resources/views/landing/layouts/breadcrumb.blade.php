<!-- Breadcrumb section start -->
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url({{ asset('landing/assets/img/home-4/table-menu-bg.jpg') }});">
    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-medium text-center heading-font-edensor text-uppercase mb-2">
                {{ $judul }}
            </h2>
            <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                <li>
                    <a href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>
                <li>
                    <i class="fa-solid fa-angle-right"></i>
                </li>
                <li>
                    {{ $judul }}
                </li>
            </ul>
        </div>
    </div>
    <img src="{{ asset('landing/assets/img/home-4/hero4-shae-right.png') }}" alt="img"
        class="bread-shape-end position-absolute d-sm-block d-none float-bob-y">
</section>
