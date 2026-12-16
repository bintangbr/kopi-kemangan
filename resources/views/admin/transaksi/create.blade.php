@extends('admin.layouts.app')
@section('title', 'Catat Transaksi')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-transaksis.index') }}">Transaksi</a></li>
                        <li class="breadcrumb-item active">Catat</li>
                    </ol>
                </div>
                <h4 class="page-title">Catat Transaksi</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin-transaksis.store') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label class="form-label">Member</label>
                            <select name="member_id" class="form-select @error('member_id') is-invalid @enderror">
                                <option value="">-- Pilih Member --</option>
                                @foreach ($members as $item)
                                    <option value="{{ $item->id }}" {{ old('member_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }} - {{ $item->no_wa }}
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Total Belanja (Rp)</label>
                            <input type="number" name="total_belanja" class="form-control @error('total_belanja') is-invalid @enderror"
                                value="{{ old('total_belanja') }}" placeholder="Contoh: 45000">
                            <small class="text-muted">Setiap Rp {{ number_format(config('membership.rupiah_per_poin'), 0, ',', '.') }} mendapat 1 poin.</small>
                            @error('total_belanja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                                value="{{ old('keterangan') }}" placeholder="Opsional">
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary me-2">SIMPAN</button>
                        <button type="reset" class="btn btn-warning">RESET</button>
                    </form>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection
