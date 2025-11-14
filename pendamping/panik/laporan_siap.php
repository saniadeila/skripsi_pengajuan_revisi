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

  <?php
  // Ambil data dari POST
  $bulan_input = $_POST['bulan']; // Format: 2025-06
  $tanggal     = strtotime($bulan_input);

  // Array bulan Indonesia
  $bulan_indonesia = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
  ];

  // Pisahkan bulan dan tahun
  $bulan = date('m', $tanggal);
  $tahun = date('Y', $tanggal);
  $nama_bulan = $bulan_indonesia[$bulan];

  // Hasil akhir
  $format_indonesia = $nama_bulan . ' ' . $tahun;
  ?>

  <form action="panik/cetak.php" method="post" target="_blank">
    <div class="input-group ">
      <button type="button" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>

      <input type="hidden" class="col-md-2" readonly name="bulan" value="<?PHP echo $_POST['bulan'] ?>">
      <input type="text" class="col-md-2" readonly value="<?= $format_indonesia ?>">
      <span>
        &nbsp;<button type="submit" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="mdi mdi-24px mdi-printer"></i>Cetak</button>
        &nbsp;

      </span>

      <div style=" font-weight: bold; background-color: red; color: #fff;" class="btn">
        <a href="index.php?page=laporan_bantuan_emergency" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
          Kembali
        </a>
      </div>
    </div>
  </form>
  <br><br>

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
            </tr>
          </thead>
          <tbody>
            <?php
            $nomor = 1;

            $bulan = $_POST['bulan']; // format: yyyy-mm
            $tahun = date('Y', strtotime($bulan));
            $bln   = date('m', strtotime($bulan));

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
                            WHERE 
                              MONTH(tb_panik.waktu) = '$bln' 
                              AND YEAR(tb_panik.waktu) = '$tahun'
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
            
          </tr>";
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