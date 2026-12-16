@extends('admin.layouts.app')
@section('title', 'Tukar Poin')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-penukarans.index') }}">Penukaran Poin</a></li>
                        <li class="breadcrumb-item active">Tukar</li>
                    </ol>
                </div>
                <h4 class="page-title">Tukar Poin</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin-penukarans.store') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label class="form-label">Member</label>
                            <select name="member_id" class="form-select @error('member_id') is-invalid @enderror">
                                <option value="">-- Pilih Member --</option>
                                @foreach ($members as $item)
                                    <option value="{{ $item->id }}" {{ old('member_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }} - {{ $item->no_wa }} ({{ $item->poin }} poin)
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Reward</label>
                            <select name="reward_id" class="form-select @error('reward_id') is-invalid @enderror">
                                <option value="">-- Pilih Reward --</option>
                                @foreach ($rewards as $item)
                                    <option value="{{ $item->id }}" {{ old('reward_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }} - {{ $item->poin_dibutuhkan }} poin (stok {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('reward_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary me-2">TUKAR</button>
                        <button type="reset" class="btn btn-warning">RESET</button>
                    </form>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection
