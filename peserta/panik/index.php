<?php
// session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "skripsi_sania";

$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Proses jika menerima POST dari fetch()
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $raw = file_get_contents("php://input");
  file_put_contents("log_panik.txt", $raw . "\n", FILE_APPEND); // log isi kiriman

  $data = json_decode($raw, true);

  if (!isset($data['id_peserta'], $data['lat'], $data['long'])) {
    http_response_code(400);
    echo "Data tidak lengkap";
    exit;
  }

  $id_peserta = $koneksi->real_escape_string($data['id_peserta']);
  $lat = $koneksi->real_escape_string($data['lat']);
  $long = $koneksi->real_escape_string($data['long']);
  $waktu = date("Y-m-d H:i:s");

  $sql = "INSERT INTO tb_panik (id_peserta, waktu, lat, `long`)
          VALUES ('$id_peserta', '$waktu', '$lat', '$long')";

  if ($koneksi->query($sql) === TRUE) {
    echo "Data berhasil disimpan";
  } else {
    echo "Gagal menyimpan: " . $koneksi->error;
  }
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panic Button</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    #panic-button {
      background-color: red;
      color: white;
      border: none;
      font-weight: bold;
      cursor: pointer;
      z-index: 9999;
    }

    #panic-button:hover {
      background-color: darkred;
    }
  </style>
</head>

<body>
  <button class="btn btn-danger" id="panic-button">
    <i class="fas fa-exclamation-triangle"></i> PANIK!
  </button>

  <div class="card shadow my-2">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
      <h6 class="m-0 font-weight-bold" style="color:black;">Data Bantuan Emergency (Panik Button)</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Program Studi</th>
              <th>Jurusan</th>
              <th>Waktu Kejadian</th>
              <th>Lokasi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (!isset($_SESSION['id_peserta'])) {
              echo "<tr><td colspan='7'>Silakan login terlebih dahulu.</td></tr>";
            } else {
              $nomor = 1;
              $id_peserta = $_SESSION['id_peserta'];
              $query_panik = "
        SELECT 
          tb_panik.*, 
          tb_peserta.nama, 
          tb_permohonan_magang.prodi, 
          tb_permohonan_magang.jurusan
        FROM 
          tb_panik
        JOIN 
          tb_peserta ON tb_panik.id_peserta = tb_peserta.id_peserta
        JOIN 
          tb_permohonan_magang ON tb_peserta.id_peserta = tb_permohonan_magang.id_peserta
        ORDER BY waktu DESC
      ";

              $ambil_panik = $koneksi->query($query_panik);
              while ($row = $ambil_panik->fetch_assoc()) {
                echo "<tr>
              <td>" . $nomor++ . "</td>
              <td>" . htmlspecialchars($row['nama']) . "</td>
              <td>" . htmlspecialchars($row['prodi']) . "</td>
              <td>" . htmlspecialchars($row['jurusan']) . "</td>
              <td>" . htmlspecialchars($row['waktu']) . "</td>
              <td>
                <a href='https://www.google.com/maps?q=" . urlencode($row['lat']) . "," . urlencode($row['long']) . "' target='_blank'>
                  Lihat Lokasi
                </a>
              </td>
            </tr>";
              }
            }
            ?>
          </tbody>

        </table>
      </div>
    </div>
  </div>

  <script>
    const idPeserta = "<?= $_SESSION['id_peserta'] ?? '' ?>";

    document.getElementById("panic-button").addEventListener("click", function() {
      if (!idPeserta) {
        alert("Anda belum login.");
        return;
      }

      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
          const data = {
            id_peserta: idPeserta,
            lat: position.coords.latitude,
            long: position.coords.longitude
          };

          fetch("", {
              method: "POST",
              headers: {
                "Content-Type": "application/json"
              },
              body: JSON.stringify(data)
            })
            .then(res => res.text())
            .then(res => {
              alert("Data panik berhasil dikirim!");
              location.reload();
            })
            .catch(err => {
              console.error(err);
              alert("Gagal mengirim data panik.");
            });

        }, function() {
          alert("Gagal mengambil lokasi.");
        });
      } else {
        alert("Geolocation tidak didukung oleh browser.");
      }
    });
  </script>
</body>

</html>