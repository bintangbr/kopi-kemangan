<!-- Plugin js -->
<script src="{{ asset('admin/plugins/sweet-alert2/sweetalert2.min.js') }}"></script>

<!-- App js -->
<script src="{{ asset('admin/js/app.js') }}"></script>

{{-- Notifikasi dari session('success') / session('error') --}}
<script>
    @if(session('success'))
    Swal.fire({
        icon: "success",
        title: "BERHASIL",
        text: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000,
    });
    @elseif(session('error'))
    Swal.fire({
        icon: "error",
        title: "GAGAL",
        text: "{{ session('error') }}",
        showConfirmButton: false,
        timer: 2000,
    });
    @endif
</script>
