<?php
session_start();
include 'koneksi.php';

// Check username if exist
if(isset($_POST['cek_username'])){
    $query = $koneksi->query("SELECT * FROM tb_user WHERE username='$_POST[username]'");
    echo mysqli_num_rows($query);
}


// Check email if exist
if (isset($_POST['cek_email'])) {
    $query = $koneksi->query("SELECT * FROM tb_user WHERE email='$_POST[email]'");
    echo mysqli_num_rows($query);
}

if (isset($_POST['save'])) {
    //mengambil isian nama, alamat, telepon, email, username, password
    $nama = $_POST["nama"];
    $alamat = $_POST["alamat"];
    $telepon = $_POST["telepon"];
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $bidang = $_POST["bidang"];
    $tanggal_lahir = $_POST["tanggal_lahir"];

    $cek_email = $koneksi->query("SELECT * FROM tb_user WHERE email='$email'");
    $cek_username = $koneksi->query("SELECT * FROM tb_user WHERE username='$username'");
    $matched_email = $cek_email->num_rows;
    $matched_username = $cek_username->num_rows;

    // cek email
    if ($matched_email >= 1) {
        // $url = "location: daftar.php";
        echo "<script>alert('Pendaftaran Gagal, EMAIL sudah digunakan');</script>";
        echo "<script>location='daftar_admin.php';</script>";

        // cek username
    } else if ($matched_username >= 1) {
        // $url = "location: daftar.php";
        echo "<script>alert('Pendaftaran Gagal, USERNAME sudah digunakan');</script>";
        echo "<script>location='daftar_admin.php';</script>";
        // header($url."?USERNAME sudah digunakan");

        // jika memenuhi syarat, masukkan data ke database
    } else {
        //query insert ke tabel pelanggan
        $koneksi->query("INSERT INTO tb_user(nama, alamat, telepon, email, username, password, bidang, tanggal_lahir) VALUES ('$nama','$alamat','$telepon','$email','$username','$password','$bidang','$tanggal_lahir')");
        echo "<script>alert('Pendaftaran berhasil, silahkan login');</script>";
        echo "<script>location='admin/login.php';</script>";
    }

}