@extends('admin.layouts.app')
@section('title', 'Transaksi')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item active">Transaksi</li>
                    </ol>
                </div>
                <h4 class="page-title">Riwayat Transaksi</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Data Transaksi</h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <a href="{{ route('admin-transaksis.create') }}" class="btn btn-sm btn-primary">Catat Transaksi</a>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="datatable_1">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Member</th>
                                    <th>Total Belanja</th>
                                    <th>Poin Didapat</th>
                                    <th>Keterangan</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksis as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->member->nama }}<br><small class="text-muted">{{ $item->member->no_wa }}</small></td>
                                        <td data-content="{{ $item->total_belanja }}">Rp {{ number_format($item->total_belanja, 0, ',', '.') }}</td>
                                        <td data-content="{{ $item->poin_didapat }}">+{{ $item->poin_didapat }}</td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td data-content="{{ $item->created_at->timestamp }}">{{ $item->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection

@include('admin.layouts.datatable')
