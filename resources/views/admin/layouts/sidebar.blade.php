<div class="left-sidebar d-print-none">
    <!-- LOGO -->
    <div class="brand">
        <a href="{{ route('admin-dashboard') }}" class="logo">
            <span>
                <img src="{{ asset('admin/images/logo-sm.png') }}" alt="logo-small" class="logo-sm">
            </span>
            <span>
                <img src="{{ asset('admin/images/logo.png') }}" alt="logo-large" class="logo-lg logo-light">
                <img src="{{ asset('admin/images/logo-dark.png') }}" alt="logo-large" class="logo-lg logo-dark">
            </span>
        </a>
    </div>
    <div class="sidebar-user-pro media border-end">
        <div class="position-relative mx-auto">
            <img src="{{ asset('admin/images/users/user-4.jpg') }}" alt="user" class="rounded-circle thumb-md">
            <span class="online-icon position-absolute end-0"><i class="mdi mdi-record text-success"></i></span>
        </div>
        <div class="media-body ms-2 user-detail align-self-center">
            <h5 class="font-14 m-0 fw-bold">{{ auth()->user()->name }}</h5>
            <p class="opacity-50 mb-0">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <div class="menu-content h-100" data-simplebar>
        <div class="menu-body navbar-vertical">
            <div class="collapse navbar-collapse tab-content" id="sidebarCollapse">
                <!-- Navigation -->
                <ul class="navbar-nav tab-pane active" id="Main" role="tabpanel">
                    <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>enu</span><br><span class="font-10 text-secondary fw-normal">Kopi Kemangan</span></li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}" href="{{ route('admin-dashboard') }}">
                            <i class="ti ti-home menu-icon"></i><span>Dashboard</span>
                        </a>
                    </li><!--end nav-item-->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-pos.*') ? 'active' : '' }}" href="{{ route('admin-pos.index') }}">
                            <i class="ti ti-cash menu-icon"></i><span>Kasir</span>
                        </a>
                    </li><!--end nav-item-->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-pesanans.*') ? 'active' : '' }}" href="{{ route('admin-pesanans.index') }}">
                            @php $pesananMenunggu = \App\Models\Pesanan::whereIn('status', ['baru', 'diproses'])->count(); @endphp
                            <i class="ti ti-clipboard-list menu-icon"></i><span>Pesanan{{ $pesananMenunggu ? ' (' . $pesananMenunggu . ')' : '' }}</span>
                        </a>
                    </li><!--end nav-item-->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-transaksis.*') ? 'active' : '' }}" href="{{ route('admin-transaksis.index') }}">
                            <i class="ti ti-receipt menu-icon"></i><span>Transaksi</span>
                        </a>
                    </li><!--end nav-item-->

                    @if (auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-mejas.*') ? 'active' : '' }}" href="{{ route('admin-mejas.index') }}">
                            <i class="ti ti-qrcode menu-icon"></i><span>Meja &amp; QR</span>
                        </a>
                    </li><!--end nav-item-->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-produks.*') ? 'active' : '' }}" href="{{ route('admin-produks.index') }}">
                            <i class="ti ti-coffee menu-icon"></i><span>Produk</span>
                        </a>
                    </li><!--end nav-item-->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-members.*') ? 'active' : '' }}" href="{{ route('admin-members.index') }}">
                            <i class="ti ti-users menu-icon"></i><span>Member</span>
                        </a>
                    </li><!--end nav-item-->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-rewards.*') ? 'active' : '' }}" href="{{ route('admin-rewards.index') }}">
                            <i class="ti ti-gift menu-icon"></i><span>Reward</span>
                        </a>
                    </li><!--end nav-item-->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-penukarans.*') ? 'active' : '' }}" href="{{ route('admin-penukarans.index') }}">
                            <i class="ti ti-exchange menu-icon"></i><span>Penukaran Poin</span>
                        </a>
                    </li><!--end nav-item-->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin-kasirs.*') ? 'active' : '' }}" href="{{ route('admin-kasirs.index') }}">
                            <i class="ti ti-user-check menu-icon"></i><span>Akun Kasir</span>
                        </a>
                    </li><!--end nav-item-->
                    @endif
                </ul>
            </div><!--end sidebarCollapse-->
        </div>
    </div><!--end menu-content-->
</div>
