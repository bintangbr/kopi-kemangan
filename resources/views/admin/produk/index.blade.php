@extends('admin.layouts.app')
@section('title', 'Produk')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item active">Produk</li>
                    </ol>
                </div>
                <h4 class="page-title">Daftar Produk</h4>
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
                            <h4 class="card-title">Data Produk</h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <a href="{{ route('admin-produks.create') }}" class="btn btn-sm btn-primary">Tambah Produk</a>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="datatable_1">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th data-sortable="false">Foto</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th class="text-end" data-sortable="false">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produks as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><img src="{{ $item->thumbnail() }}" alt="{{ $item->nama }}" class="rounded thumb-md"></td>
                                        <td>{{ $item->nama }}<br><small class="text-muted">{{ $item->deskripsi }}</small></td>
                                        <td>{{ $item->kategori }}</td>
                                        <td data-content="{{ $item->harga }}">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td>{{ $item->tersedia ? 'Tersedia' : 'Habis' }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('admin-produks.destroy', $item->id) }}" method="POST" class="form-hapus">
                                                @csrf
                                                @method('DELETE')
                                                <a href="{{ route('admin-produks.edit', $item->id) }}" class="btn btn-sm btn-soft-primary"><i class="ti ti-edit"></i></a>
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
