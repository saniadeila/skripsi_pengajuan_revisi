<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../PHPMailer/src/Exception.php';
include '../koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['user']);
    $query = $koneksi->query("SELECT * FROM tb_peserta WHERE username = '$username'");

    if ($query->num_rows > 0) {
        $data = $query->fetch_assoc();
        $email = $data['email'];
        $password = $data['password']; // Jika menggunakan hash, gunakan link reset
        $nama = $data['nama'];

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'layananmail2@gmail.com';
            $mail->Password   = 'xgqxcdjzldeyjqxo'; // App Password Gmail
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;

            $mail->setFrom('layananmail2@gmail.com', 'DPPKBPM Kota Banjarmasin');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Permintaan Lupa Password Peserta';

            $mail->Body = "
                <p>Yth. <strong>$nama</strong>,</p>
                <p>Berikut adalah informasi akun peserta Anda:</p>
                <ul>
                    <li>Username: <strong>$username</strong></li>
                    <li>Password: <strong>$password</strong></li>
                </ul>
                <p>Silakan login melalui: <a href='http://localhost/skripsi_sania/peserta/'>Halaman Login peserta</a></p>
                <p><em>Jika Anda tidak meminta pemulihan ini, abaikan email ini.</em></p>
            ";

            $mail->send();
            echo "<script>alert('Password berhasil dikirim ke email.'); window.location='login.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Email gagal dikirim: {$mail->ErrorInfo}'); window.location='lupa_password.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan'); window.location='lupa_password.php';</script>";
    }
}
