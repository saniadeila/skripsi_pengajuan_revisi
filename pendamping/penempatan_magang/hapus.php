<?php
// $ambil = $koneksi->query("SELECT * FROM tb_penempatan_magang WHERE id_penempatan='$_GET[id]'");
// $pecah = $ambil->fetch_assoc();


$ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_penempatan_magang, tb_peserta where tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_penempatan_magang.id_penempatan ='$_GET[id]'");
$pecah = $ambil->fetch_assoc();

$id_peserta =  $pecah['nama'];


$koneksi->query("DELETE FROM tb_penempatan_magang WHERE id_penempatan='$_GET[id]'");

$koneksi->query("UPDATE tb_peserta SET status_sekarang = '' WHERE tb_peserta.id_peserta = '$id_peserta';");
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
            window.location.href = 'index.php?page=penempatan_magang';
        }
    });
</script>