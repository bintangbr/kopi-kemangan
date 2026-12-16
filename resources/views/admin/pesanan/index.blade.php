@extends('admin.layouts.app')
@section('title', 'Pesanan')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item active">Pesanan</li>
                    </ol>
                </div>
                <h4 class="page-title">Riwayat Pesanan</h4>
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
                            <h4 class="card-title">Penjualan hari ini: Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <a href="{{ route('admin-pos.index') }}" class="btn btn-sm btn-primary">Buka Kasir</a>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="datatable_1">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Metode</th>
                                    <th>Sumber</th>
                                    <th>Meja</th>
                                    <th>Status</th>
                                    <th>Waktu</th>
                                    <th class="text-end" data-sortable="false">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pesanans as $item)
                                    <tr>
                                        <td>{{ $item->kode }}</td>
                                        <td>{{ $item->member->nama ?? $item->nama_pelanggan ?? 'Umum' }}</td>
                                        <td data-content="{{ $item->total }}">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                        <td>{{ \App\Models\Pesanan::METODE_LABEL[$item->metode_bayar] ?? ($item->xendit_invoice_id ? 'Menunggu bayar online' : '-') }}</td>
                                        <td>{{ ucfirst($item->sumber) }}</td>
                                        <td>{{ $item->meja ? 'Meja ' . $item->meja->nomor : '-' }}</td>
                                        <td>{{ ucfirst($item->status) }}</td>
                                        <td data-content="{{ $item->created_at->timestamp }}">{{ $item->created_at->format('d M Y H:i') }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('admin-pesanans.show', $item->id) }}" class="btn btn-sm btn-soft-primary"><i class="ti ti-eye"></i></a>
                                        </td>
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
