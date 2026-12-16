@extends('admin.layouts.app')
@section('title', 'Edit Meja')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-mejas.index') }}">Meja</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Edit Meja</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin-mejas.update', $meja->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="form-label">Nomor Meja</label>
                            <input type="text" name="nomor" class="form-control @error('nomor') is-invalid @enderror"
                                value="{{ old('nomor', $meja->nomor) }}">
                            @error('nomor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input type="hidden" name="aktif" value="0">
                            <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" @checked(old('aktif', $meja->aktif))>
                            <label class="form-check-label" for="aktif">Aktif (QR bisa dipakai memesan)</label>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="ganti_kode" value="1" class="form-check-input" id="ganti_kode">
                            <label class="form-check-label" for="ganti_kode">Buat QR baru (QR lama tidak bisa dipakai lagi, stiker harus dicetak ulang)</label>
                        </div>

                        <button type="submit" class="btn btn-primary me-2">SIMPAN</button>
                        <a href="{{ route('admin-mejas.index') }}" class="btn btn-warning">KEMBALI</a>
                    </form>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection
