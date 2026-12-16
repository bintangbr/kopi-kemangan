<!DOCTYPE html>
<html lang="id">

<head>
    @include('admin.layouts.head')
</head>

<body id="body" class="dark-sidebar">

    <!-- leftbar-menu -->
    @include('admin.layouts.sidebar')
    <!-- end leftbar-menu -->

    <!-- Top Bar Start -->
    @include('admin.layouts.header')
    <!-- Top Bar End -->

    <div class="page-wrapper">

        <!-- Page Content-->
        <div class="page-content-tab">
            @yield('content')

            <!-- Footer -->
            @include('admin.layouts.footer')
        </div>
        <!-- end page content -->
    </div>
    <!-- end page-wrapper -->

    <!-- Javascript -->
    @include('admin.layouts.script')
    {{-- script per halaman (@push('scripts')) dirender SETELAH library JS dimuat --}}
    @stack('scripts')
</body>

</html>
