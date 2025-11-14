<?php
$ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang WHERE id_permohonan='$_GET[id]'");
$pecah = $ambil->fetch_assoc();

$koneksi->query("DELETE FROM tb_permohonan_magang WHERE id_permohonan='$_GET[id]'");
?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Notifikasi setelah data dihapus -->
<script>
    Swal.fire({
        title: 'Berhasil!',
        text: 'Data berhasil dihapus.',
        icon: 'success',
        confirmButtonText: 'OK'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'index.php?page=permohonan_diterima';
        }
    });
</script>