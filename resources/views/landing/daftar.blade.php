@extends('landing.layouts.app')
@section('title', 'Daftar Member')
@section('content')

    @include('landing.layouts.breadcrumb', ['judul' => 'Daftar Member'])

    <!-- contact hero start -->
    <section class="contact-section fix section-padding position-relative">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-5 col-lg-6">
                    <div class="wow fadeInUp" data-wow-delay="0.9s">
                        <div class="section-title-style mb-30">
                            <h2 class="wow fadeInUp mb-sm-3 fw-bold fs-32 mb-2 white-clr text-black lh-1 fw-semibold text-capitalize text-capitalize"
                                data-wow-delay=".4s">
                                Gabung Jadi Member
                            </h2>
                            <p class="fs-16 wow fadeInUp" data-wow-delay="0.6s">Gratis. Kumpulkan poin dari setiap belanja dan pesan menu lewat website.</p>
                        </div>

                        @include('landing.layouts.notifikasi')
                        @include('landing.layouts.info-meja')

                        <form action="{{ route('daftar.proses') }}" method="POST" class="billing-form reservation-form p-0">
                            @csrf
                            <div class="row g-lg-4 g-3">
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" aria-label="Nama lengkap" required>
                                        @error('nama')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <input type="tel" name="no_wa" value="{{ old('no_wa') }}" placeholder="No. WhatsApp (08xxxxxxxxxx)" aria-label="No. WhatsApp" required>
                                        @error('no_wa')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="password" name="password" placeholder="Password (min. 6 karakter)" aria-label="Password" required>
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="password" name="password_confirmation" placeholder="Ulangi password" aria-label="Ulangi password" required>
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-4">
                                    <button type="submit" class="theme-btn theme-btn-coffee btn-dark-common rounded-pill py-3 px-5">
                                        Daftar <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                                <div class="col-sm-12">
                                    <p class="fs-16">Sudah jadi member? <a href="{{ route('masuk') }}" class="text-decoration-underline">Masuk di sini</a></p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @include('landing.layouts.info-member')
            </div>
        </div>
    </section>

@endsection
