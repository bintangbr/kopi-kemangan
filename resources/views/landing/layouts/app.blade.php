<!DOCTYPE html>
<html lang="id">

<head>
    @include('landing.layouts.head')
</head>

<body class="body-bg">

    <!-- Preloader Start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                @foreach (str_split('KOPI') as $huruf)
                    <span data-text-preloader="{{ $huruf }}" class="letters-loading">
                        {{ $huruf }}
                    </span>
                @endforeach
            </div>
            <p class="text-center">Memuat</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Section Start -->
    @include('landing.layouts.header')

    @yield('content')

    <!-- Footer section start -->
    @include('landing.layouts.footer')

    <!--<< All JS Plugins >>-->
    @include('landing.layouts.script')
    @stack('scripts')
</body>

</html>
