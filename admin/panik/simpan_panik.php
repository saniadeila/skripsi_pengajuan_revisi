<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "skripsi_sania";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data JSON
$raw = file_get_contents("php://input");
file_put_contents("log_panik.txt", $raw . "\n", FILE_APPEND); // log isi kiriman

$data = json_decode($raw, true);

if (!isset($data['id_peserta'], $data['lat'], $data['long'])) {
    http_response_code(400);
    echo "Data tidak lengkap";
    exit;
}

$id_peserta = $conn->real_escape_string($data['id_peserta']);
$lat = $conn->real_escape_string($data['lat']);
$long = $conn->real_escape_string($data['long']);
$waktu = date("Y-m-d H:i:s");

// PASTIKAN NAMA KOLOM SESUAI TABEL!
$sql = "INSERT INTO tb_panik (id_peserta, waktu, lat, `long`)
        VALUES ('$id_peserta', '$waktu', '$lat', '$long')";

if ($conn->query($sql) === TRUE) {
    echo "Data berhasil disimpan";
} else {
    echo "Gagal menyimpan: " . $conn->error;
}

$conn->close();
