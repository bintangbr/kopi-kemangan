{{-- Datatable bawaan template (simple-datatables) untuk tabel #datatable_1 --}}
@push('styles')
<link href="{{ asset('admin/plugins/datatables/datatable.css') }}" rel="stylesheet" type="text/css" />
@endpush

@push('scripts')
<script src="{{ asset('admin/plugins/datatables/simple-datatables.js') }}"></script>
<script>
    new simpleDatatables.DataTable('#datatable_1', {
        searchable: true,
        fixedHeight: false,
        labels: {
            placeholder: 'Cari...',
            perPage: '{select} data per halaman',
            noRows: 'Data Masih Kosong',
            info: 'Menampilkan {start} - {end} dari {rows} data',
        },
    });
</script>
@endpush
