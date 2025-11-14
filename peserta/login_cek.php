<?php
session_start();
include '../koneksi.php';

if (isset($_POST['login'])) 
{
    $username = $_POST['user'];
    $password = $_POST['pass'];
    // $captcha = $_POST['captcha'];

    if($username == ""){
        header('location: login.php?Username Kosong');
    } else {
        $ambil = $koneksi->query("SELECT * FROM tb_peserta WHERE username='$username' AND password = '$password'");
        
        $yangcocok = $ambil->num_rows;
        if ($yangcocok==1) 
        {

            while ($row = $ambil->fetch_assoc()) {
                $_SESSION['id_peserta'] = $row['id_peserta'];
                $_SESSION['nama'] = $row['nama'];
                $_SESSION['status_peserta'] = $row['status_peserta'];
                $_SESSION['status_sekarang'] = $row['status_sekarang'];
            }
            
            // $_SESSION['nama'] = $tes['nama'];
            // $_SESSION['admin']= $ambil->fetch_assoc();

            echo "<script>alert('Login Sukses');</script>";
            echo "<meta http-equiv='refresh' content='1;url=index.php'>";
        }
        else
        {
            echo "<script>alert('Login Gagal');</script>";
            echo "<meta http-equiv='refresh' content='1;url=login.php'>";
        }
    }
}