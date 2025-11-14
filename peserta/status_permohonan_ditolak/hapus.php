<?php
$ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang WHERE id_permohonan='$_GET[id]'");
$pecah = $ambil->fetch_assoc();

$koneksi->query("DELETE FROM tb_permohonan_magang WHERE id_permohonan='$_GET[id]'");

echo "<script>alert('Data Terhapus');</script>";
echo "<script>location='index.php?page=permohonan_magang';</script>";
?>