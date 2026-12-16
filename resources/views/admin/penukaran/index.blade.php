@extends('admin.layouts.app')
@section('title', 'Penukaran Poin')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item active">Penukaran Poin</li>
                    </ol>
                </div>
                <h4 class="page-title">Riwayat Penukaran Poin</h4>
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
                            <h4 class="card-title">Data Penukaran</h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <a href="{{ route('admin-penukarans.create') }}" class="btn btn-sm btn-primary">Tukar Poin</a>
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
                                    <th>Reward</th>
                                    <th>Poin Dipakai</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penukarans as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->member->nama }}<br><small class="text-muted">{{ $item->member->no_wa }}</small></td>
                                        <td>{{ $item->reward->nama }}</td>
                                        <td data-content="{{ $item->poin_dipakai }}">-{{ $item->poin_dipakai }}</td>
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
