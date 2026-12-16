<script>
    // Konfirmasi SweetAlert sebelum form hapus dikirim.
    // Dipasang di document karena datatable membuat ulang baris saat pindah halaman / diurutkan.
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.classList.contains('form-hapus')) return;

        e.preventDefault();
        Swal.fire({
            title: 'Yakin hapus data ini?',
            text: 'Data yang dihapus tidak bisa dikembalikan',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>
