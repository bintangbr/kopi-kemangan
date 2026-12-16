@php $mejaAktif = \App\Models\Meja::dariSesi(); @endphp
@if ($mejaAktif)
    <div class="border rounded-12 p-3 mb-4 text-center bg-white">
        <h5 class="heading-font-edensor text-dark text-uppercase mb-1">Meja {{ $mejaAktif->nomor }}</h5>
        <p class="fs-15 mb-1">Pesanan kamu akan diantar ke meja ini, tidak perlu antre di kasir.</p>
        <form action="{{ route('meja.lepas') }}" method="POST">
            @csrf
            <button type="submit" class="btn p-0 border-0 fs-14 text-decoration-underline">Bukan meja ini? Batalkan</button>
        </form>
    </div>
@endif
