@extends('admin.layouts.app')
@section('title', 'Member')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item active">Member</li>
                    </ol>
                </div>
                <h4 class="page-title">Daftar Member</h4>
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
                            <h4 class="card-title">Data Member</h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <a href="{{ route('admin-members.create') }}" class="btn btn-sm btn-primary">Tambah Member</a>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="datatable_1">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>No. WhatsApp</th>
                                    <th>Poin</th>
                                    <th>Terdaftar</th>
                                    <th class="text-end" data-sortable="false">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($members as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->no_wa }}</td>
                                        <td data-content="{{ $item->poin }}">{{ number_format($item->poin, 0, ',', '.') }} poin</td>
                                        <td data-content="{{ $item->created_at->timestamp }}">{{ $item->created_at->format('d M Y') }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('admin-members.destroy', $item->id) }}" method="POST" class="form-hapus">
                                                @csrf
                                                @method('DELETE')
                                                <a href="{{ route('admin-members.edit', $item->id) }}" class="btn btn-sm btn-soft-primary"><i class="ti ti-edit"></i></a>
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
