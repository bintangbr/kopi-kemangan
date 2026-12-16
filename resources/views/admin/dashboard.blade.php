@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
                <h4 class="page-title">Dashboard</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="row d-flex">
                        <div class="col-3">
                            <i class="ti ti-users font-36 align-self-center text-dark"></i>
                        </div><!--end col-->
                        <div class="col-12 ms-auto align-self-center mt-3">
                            <h3 class="text-dark my-0 font-22 fw-bold">{{ number_format($totalMember, 0, ',', '.') }}</h3>
                            <p class="text-muted mb-0 fw-semibold">Total Member</p>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
        <div class="col-lg-3 col-md-6">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="row d-flex">
                        <div class="col-3">
                            <i class="ti ti-coin font-36 align-self-center text-dark"></i>
                        </div><!--end col-->
                        <div class="col-12 ms-auto align-self-center mt-3">
                            <h3 class="text-dark my-0 font-22 fw-bold">{{ number_format($totalPoin, 0, ',', '.') }}</h3>
                            <p class="text-muted mb-0 fw-semibold">Poin Beredar</p>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
        <div class="col-lg-3 col-md-6">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="row d-flex">
                        <div class="col-3">
                            <i class="ti ti-receipt font-36 align-self-center text-dark"></i>
                        </div><!--end col-->
                        <div class="col-12 ms-auto align-self-center mt-3">
                            <h3 class="text-dark my-0 font-22 fw-bold">{{ number_format($transaksiHariIni, 0, ',', '.') }}</h3>
                            <p class="text-muted mb-0 fw-semibold">Transaksi Hari Ini</p>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
        <div class="col-lg-3 col-md-6">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="row d-flex">
                        <div class="col-3">
                            <i class="ti ti-gift font-36 align-self-center text-dark"></i>
                        </div><!--end col-->
                        <div class="col-12 ms-auto align-self-center mt-3">
                            <h3 class="text-dark my-0 font-22 fw-bold">{{ number_format($totalPenukaran, 0, ',', '.') }}</h3>
                            <p class="text-muted mb-0 fw-semibold">Total Penukaran</p>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Transaksi Terbaru</h4>
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Member</th>
                                    <th>Belanja</th>
                                    <th>Poin</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transaksis as $item)
                                    <tr>
                                        <td>{{ $item->member->nama }}</td>
                                        <td>Rp {{ number_format($item->total_belanja, 0, ',', '.') }}</td>
                                        <td>+{{ $item->poin_didapat }}</td>
                                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada transaksi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Penukaran Terbaru</h4>
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Member</th>
                                    <th>Reward</th>
                                    <th>Poin</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($penukarans as $item)
                                    <tr>
                                        <td>{{ $item->member->nama }}</td>
                                        <td>{{ $item->reward->nama }}</td>
                                        <td>-{{ $item->poin_dipakai }}</td>
                                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada penukaran</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection
