@extends('admin.layouts.app')
@section('title', 'Meja')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item active">Meja</li>
                    </ol>
                </div>
                <h4 class="page-title">Daftar Meja</h4>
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
                            <h4 class="card-title">Data Meja &amp; QR Code</h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <a href="{{ route('admin-mejas.create') }}" class="btn btn-sm btn-primary">Tambah Meja</a>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="datatable_1">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Meja</th>
                                    <th>Status</th>
                                    <th>Jumlah Pesanan</th>
                                    <th class="text-end" data-sortable="false">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mejas as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>Meja {{ $item->nomor }}</td>
                                        <td>{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                                        <td data-content="{{ $item->pesanans_count }}">{{ $item->pesanans_count }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('admin-mejas.destroy', $item->id) }}" method="POST" class="form-hapus">
                                                @csrf
                                                @method('DELETE')
                                                <a href="{{ route('admin-mejas.show', $item->id) }}" class="btn btn-sm btn-soft-primary" title="QR Code"><i class="ti ti-qrcode"></i></a>
                                                <a href="{{ route('admin-mejas.edit', $item->id) }}" class="btn btn-sm btn-soft-primary"><i class="ti ti-edit"></i></a>
                                                <button type="submit" class="btn btn-sm btn-soft-danger"><i class="ti ti-trash"></i></button>
                                            </form>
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

@push('scripts')
@include('admin.layouts.konfirmasi-hapus')
@endpush

@include('admin.layouts.datatable')
