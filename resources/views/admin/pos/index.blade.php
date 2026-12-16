@extends('admin.layouts.app')
@section('title', 'Kasir')
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Kopi Kemangan</a></li>
                        <li class="breadcrumb-item active">Kasir</li>
                    </ol>
                </div>
                <h4 class="page-title">Kasir</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-7">
            <div class="mb-3">
                <button type="button" class="btn btn-sm btn-primary me-1 tombol-kategori" data-kategori="">Semua</button>
                @foreach ($produks->pluck('kategori')->unique() as $kategori)
                    <button type="button" class="btn btn-sm btn-soft-primary me-1 tombol-kategori" data-kategori="{{ $kategori }}">{{ $kategori }}</button>
                @endforeach
            </div>

            <div class="row">
                @forelse ($produks as $item)
                    <div class="col-md-6 col-xl-4 kartu-produk" data-id="{{ $item->id }}" data-nama="{{ $item->nama }}"
                        data-harga="{{ $item->harga }}" data-kategori="{{ $item->kategori }}">
                        <div class="card">
                            <div class="card-body text-center">
                                <img src="{{ $item->thumbnail() }}" alt="{{ $item->nama }}" class="rounded thumb-xl mb-2">
                                <br>
                                <small class="text-muted">{{ $item->kategori }}</small>
                                <h5 class="font-14 mt-2">{{ $item->nama }}</h5>
                                <p class="fw-bold text-dark">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                                <button type="button" class="btn btn-sm btn-soft-primary tombol-tambah">
                                    <i class="ti ti-plus"></i> Tambah
                                </button>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div><!--end col-->
                @empty
                    <div class="col-12">
                        <p class="text-muted">Belum ada produk tersedia.@if (auth()->user()->isAdmin()) <a href="{{ route('admin-produks.create') }}">Tambah produk</a>@endif</p>
                    </div>
                @endforelse
            </div><!--end row-->
        </div><!--end col-->

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Keranjang</h4>
                </div><!--end card-header-->
                <div class="card-body">
                    <form action="{{ route('admin-pos.store') }}" method="POST" id="form-pos">
                        @csrf

                        <div class="table-responsive">
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="isi-keranjang"></tbody>
                            </table>
                        </div>
                        @error('items')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        @error('items.*')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="d-flex justify-content-between mb-3">
                            <h4 class="m-0">Total</h4>
                            <h4 class="m-0" id="total">Rp 0</h4>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Member</label>
                            <select name="member_id" class="form-select @error('member_id') is-invalid @enderror">
                                <option value="">Bukan member</option>
                                @foreach ($members as $item)
                                    <option value="{{ $item->id }}" @selected(old('member_id') == $item->id)>{{ $item->nama }} - {{ $item->no_wa }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Member mendapat 1 poin setiap Rp {{ number_format(config('membership.rupiah_per_poin'), 0, ',', '.') }}.</small>
                            @error('member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                value="{{ old('nama_pelanggan') }}" placeholder="Opsional">
                            @error('nama_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Metode Bayar</label>
                            <select name="metode_bayar" id="metode-bayar" class="form-select @error('metode_bayar') is-invalid @enderror">
                                @foreach (\App\Models\Pesanan::METODE_BAYAR as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected(old('metode_bayar') == $nilai)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if (\App\Services\Xendit::aktif())
                                <small class="text-muted">QRIS: kode QR dengan nominal belanja muncul setelah klik BAYAR, lunas otomatis saat pelanggan membayar.</small>
                            @endif
                            @error('metode_bayar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="bagian-tunai">
                            <div class="form-group mb-3">
                                <label class="form-label">Uang Diterima (Rp)</label>
                                <input type="number" name="bayar" id="bayar" min="0" class="form-control @error('bayar') is-invalid @enderror"
                                    value="{{ old('bayar') }}">
                                @error('bayar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Kembalian</span>
                                <span class="fw-bold" id="kembalian">Rp 0</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary me-2" id="tombol-bayar">BAYAR</button>
                        <button type="button" class="btn btn-warning" id="tombol-kosongkan">KOSONGKAN</button>
                    </form>
                </div><!--end card-body-->
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->
</div><!-- container -->
@endsection

@push('scripts')
<script>
    const produk = {};
    document.querySelectorAll('.kartu-produk').forEach(function (kartu) {
        produk[kartu.dataset.id] = { nama: kartu.dataset.nama, harga: Number(kartu.dataset.harga) };
        kartu.querySelector('.tombol-tambah').addEventListener('click', () => ubahJumlah(kartu.dataset.id, 1));
    });

    // Isi keranjang dipulihkan kalau validasi gagal
    const keranjang = {};
    Object.entries(@json(old('items', []))).forEach(function ([id, jumlah]) {
        if (produk[id]) keranjang[id] = Number(jumlah);
    });

    const rupiah = (angka) => 'Rp ' + angka.toLocaleString('id-ID');
    const hitungTotal = () => Object.entries(keranjang).reduce((total, [id, jumlah]) => total + produk[id].harga * jumlah, 0);

    function ubahJumlah(id, selisih) {
        keranjang[id] = Math.min((keranjang[id] || 0) + selisih, 100);
        if (keranjang[id] <= 0) delete keranjang[id];
        tampilkan();
    }

    function buatTombol(ikon, aksi) {
        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'btn btn-sm btn-soft-primary';
        tombol.innerHTML = '<i class="ti ' + ikon + '"></i>';
        tombol.addEventListener('click', aksi);
        return tombol;
    }

    function tampilkan() {
        const isi = document.getElementById('isi-keranjang');
        isi.replaceChildren();

        Object.entries(keranjang).forEach(function ([id, jumlah]) {
            const baris = isi.insertRow();
            baris.insertCell().textContent = produk[id].nama;

            const kolomJumlah = baris.insertCell();
            kolomJumlah.className = 'text-nowrap';
            const angka = document.createElement('span');
            angka.className = 'mx-2';
            angka.textContent = jumlah;
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'items[' + id + ']';
            input.value = jumlah;
            kolomJumlah.append(buatTombol('ti-minus', () => ubahJumlah(id, -1)), angka, buatTombol('ti-plus', () => ubahJumlah(id, 1)), input);

            const subtotal = baris.insertCell();
            subtotal.className = 'text-end text-nowrap';
            subtotal.textContent = rupiah(produk[id].harga * jumlah);
        });

        if (!isi.rows.length) {
            const kosong = isi.insertRow().insertCell();
            kosong.colSpan = 3;
            kosong.className = 'text-center text-muted';
            kosong.textContent = 'Keranjang masih kosong';
        }

        document.getElementById('total').textContent = rupiah(hitungTotal());
        hitungKembalian();
    }

    function hitungKembalian() {
        const tunai = document.getElementById('metode-bayar').value === 'tunai';
        const total = hitungTotal();
        const bayar = Number(document.getElementById('bayar').value);

        document.getElementById('bagian-tunai').classList.toggle('d-none', !tunai);
        document.getElementById('kembalian').textContent = rupiah(Math.max(bayar - total, 0));
        document.getElementById('tombol-bayar').disabled = total === 0 || (tunai && bayar < total);
    }

    document.getElementById('bayar').addEventListener('input', hitungKembalian);
    document.getElementById('metode-bayar').addEventListener('change', hitungKembalian);
    document.getElementById('tombol-kosongkan').addEventListener('click', function () {
        Object.keys(keranjang).forEach((id) => delete keranjang[id]);
        document.getElementById('bayar').value = '';
        tampilkan();
    });

    // Cegah pesanan tersimpan dua kali karena tombol diklik berulang
    document.getElementById('form-pos').addEventListener('submit', function () {
        document.getElementById('tombol-bayar').disabled = true;
    });

    document.querySelectorAll('.tombol-kategori').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            document.querySelectorAll('.tombol-kategori').forEach(function (lain) {
                lain.classList.toggle('btn-primary', lain === tombol);
                lain.classList.toggle('btn-soft-primary', lain !== tombol);
            });
            document.querySelectorAll('.kartu-produk').forEach(function (kartu) {
                kartu.classList.toggle('d-none', tombol.dataset.kategori !== '' && kartu.dataset.kategori !== tombol.dataset.kategori);
            });
        });
    });

    tampilkan();
</script>
@endpush
