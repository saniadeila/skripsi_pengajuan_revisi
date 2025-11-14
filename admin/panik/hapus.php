<?php
$ambil = $koneksi->query("SELECT * FROM tb_kritik WHERE id_kritik='$_GET[id]'");
$pecah = $ambil->fetch_assoc();

$koneksi->query("DELETE FROM tb_kritik WHERE id_kritik='$_GET[id]'");

echo "<script>alert('Data Terhapus');</script>";
echo "<script>location='index.php?page=kritik';</script>";
?>