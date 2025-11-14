<?php
session_start();
include 'koneksi.php';

// Check username if exist
// if (isset($_POST['cek_username'])) {
//     $query = $koneksi->query("SELECT * FROM tb_peserta WHERE username='$_POST[username]'");
//     echo mysqli_num_rows($query);
// }

// Check email if exist
if (isset($_POST['cek_email'])) {
    $query = $koneksi->query("SELECT * FROM tb_peserta WHERE email='$_POST[email]'");
    echo mysqli_num_rows($query);
}

if (isset($_POST['save'])) {

    $surat_magang = $_FILES['surat_magang']['name'];
    $lokasi = $_FILES['surat_magang']['tmp_name'];

    //mengambil isian nama, alamat, telepon, email, username, password
    $nama = $_POST["nama"];
    $alamat = $_POST["alamat"];
    $telepon = $_POST["telepon"];
    $email = $_POST["email"];
    // $username = $_POST["username"];
    // $password = $_POST["password"];
    $status_peserta = $_POST["status_peserta"];
    $jenis_kelamin = $_POST["jenis_kelamin"];
    $instansi = $_POST["instansi"];

    $tanggal_permohonan = $_POST["tanggal_permohonan"];
    $nomor_kode = $_POST["nomor_kode"];
    $prodi = $_POST["prodi"];
    $jurusan = $_POST["jurusan"];
    $keterampilan = $_POST["keterampilan"];
    $pengalaman = $_POST["pengalaman"];
    $status = $_POST["status"];

    // cek apakah email dan username sudah digunakan
    $cek_email = $koneksi->query("SELECT * FROM tb_peserta WHERE email='$email'");
    $matched_email = $cek_email->num_rows;
    
    // $cek_username = $koneksi->query("SELECT * FROM tb_peserta WHERE username='$username'");
    // $matched_username = $cek_username->num_rows;

    // cek email
    if ($matched_email >= 1) {
        echo "<script>alert('Pendaftaran Gagal, EMAIL sudah digunakan');</script>";
        echo "<script>location='daftar.php';</script>";

        // cek username
        // } else if ($matched_username >= 1) {
        //     echo "<script>alert('Pendaftaran Gagal, USERNAME sudah digunakan');</script>";
        //     echo "<script>location='daftar.php';</script>";

    } else {
        if (!empty($lokasi)) {
            // Ekstensi file
            $ext = pathinfo($surat_magang, PATHINFO_EXTENSION);

            // Nama baru dengan timestamp dan hash acak
            $nama_baru = 'magang_' . time() . '_' . uniqid() . '.' . $ext;

            // Pindahkan file dengan nama baru
            move_uploaded_file($lokasi, "surat_magang/" . $nama_baru);

            // Simpan data ke tb_peserta
            $koneksi->query("INSERT INTO tb_peserta (nama, alamat, telepon, email, status_peserta, jenis_kelamin, instansi) 
                            VALUES ('$nama','$alamat','$telepon','$email','$status_peserta','$jenis_kelamin','$instansi')");

            // $koneksi->query("INSERT INTO tb_peserta (nama, alamat, telepon, email, username, password, status_peserta, jenis_kelamin, instansi) 
            //                 VALUES ('$nama','$alamat','$telepon','$email','$username','$password','$status_peserta','$jenis_kelamin','$instansi')");

            // Ambil id peserta terakhir
            $id_peserta = $koneksi->insert_id;

            // Simpan data ke tb_permohonan_magang
            $koneksi->query("INSERT INTO tb_permohonan_magang (tanggal_permohonan, id_peserta, nomor_kode, prodi, jurusan, keterampilan, pengalaman, status, surat_magang) 
                            VALUES('$tanggal_permohonan','$id_peserta','$nomor_kode','$prodi','$jurusan','$keterampilan','$pengalaman','Menunggu Verifikasi','$nama_baru')");

            echo "<script>alert('Pendaftaran berhasil, mohon tunggu dan cek email anda secara berkala untuk mengetahui status permohonan pendaftaran anda');</script>";
            echo "<script>location='index.php';</script>";
        } else {
            // Simpan data ke tb_peserta
            $koneksi->query("INSERT INTO tb_peserta (nama, alamat, telepon, email,  status_peserta, jenis_kelamin, instansi) 
                            VALUES ('$nama','$alamat','$telepon','$email','$status_peserta','$jenis_kelamin','$instansi')");
                            
            // $koneksi->query("INSERT INTO tb_peserta (nama, alamat, telepon, email, username, password, status_peserta, jenis_kelamin, instansi) 
            //                 VALUES ('$nama','$alamat','$telepon','$email','$username','$password','$status_peserta','$jenis_kelamin','$instansi')");

            // Ambil id peserta terakhir
            $id_peserta = $koneksi->insert_id;

            // Simpan data ke tb_permohonan_magang
            $koneksi->query("INSERT INTO tb_permohonan_magang (tanggal_permohonan, id_peserta, nomor_kode, prodi, jurusan, keterampilan, pengalaman, status) 
                            VALUES('$tanggal_permohonan','$id_peserta','$nomor_kode','$prodi','$jurusan','$keterampilan','$pengalaman','Menunggu Verifikasi')");

            echo "<script>alert('Pendaftaran berhasil tanpa unggahan surat magang.');</script>";
            echo "<script>location='index.php';</script>";
        }
    }
}
