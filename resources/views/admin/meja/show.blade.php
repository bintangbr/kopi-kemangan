@extends('admin.layouts.app')
@section('title', 'QR Meja ' . $meja->nomor)
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row d-print-none">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-mejas.index') }}">Meja</a></li>
                        <li class="breadcrumb-item active">QR Code</li>
                    </ol>
                </div>
                <h4 class="page-title">QR Code Meja {{ $meja->nomor }}</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h4 class="mb-1">Kopi Kemangan</h4>
                    <h2 class="mb-3">Meja {{ $meja->nomor }}</h2>
                    <div class="mb-3">{!! $meja->qrSvg() !!}</div>
                    <p class="mb-1">Scan untuk pesan dari meja tanpa antre</p>
                    <p class="text-muted mb-3">Masuk dengan akun member, pilih menu, pesanan diantar ke meja</p>

                    @unless ($meja->aktif)
                        <p class="text-danger d-print-none">Meja ini nonaktif, QR belum bisa dipakai memesan.</p>
                    @endunless

                    <p class="text-muted small text-break d-print-none">{{ $meja->url() }}</p>    
                    

                    <div class="d-print-none">
                        <button type="button" class="btn btn-primary me-2" onclick="window.print()"><i class="ti ti-printer"></i> CETAK</button>
                        <a href="{{ route('admin-mejas.index') }}" class="btn btn-warning">KEMBALI</a>
                    </div>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection
