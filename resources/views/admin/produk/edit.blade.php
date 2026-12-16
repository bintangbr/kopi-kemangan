@extends('admin.layouts.app')
@section('title', 'Edit Produk')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-produks.index') }}">Produk</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Edit Produk</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin-produks.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $produk->nama) }}" placeholder="Masukkan nama produk">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                                @foreach (\App\Models\Produk::KATEGORI as $kategori)
                                    <option value="{{ $kategori }}" @selected(old('kategori', $produk->kategori) == $kategori)>{{ $kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror"
                                placeholder="Opsional">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Foto Produk</label>
                            @if ($produk->foto)
                                <div class="mb-2">
                                    <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama }}" class="rounded thumb-xl">
                                </div>
                                <div class="form-check mb-2">
                                    <input type="checkbox" name="hapus_foto" value="1" class="form-check-input" id="hapus_foto">
                                    <label class="form-check-label" for="hapus_foto">Hapus foto ini</label>
                                </div>
                            @endif
                            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror">
                            <small class="text-muted">Kosongkan jika foto tidak diganti. JPG, PNG, atau WebP, maksimal 4 MB. Foto dipotong persegi otomatis.</small>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                value="{{ old('harga', $produk->harga) }}" placeholder="Contoh: 18000">
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Status</label>
                            <select name="tersedia" class="form-select @error('tersedia') is-invalid @enderror">
                                <option value="1" @selected(old('tersedia', $produk->tersedia) == 1)>Tersedia</option>
                                <option value="0" @selected(old('tersedia', $produk->tersedia) == 0)>Habis</option>
                            </select>
                            @error('tersedia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                        <a href="{{ route('admin-produks.index') }}" class="btn btn-warning">BATAL</a>
                    </form>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection
