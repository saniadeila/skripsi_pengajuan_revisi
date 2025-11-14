<?php
include '../koneksi.php';

// Ambil data jumlah
$jml_bidang = mysqli_num_rows($koneksi->query("SELECT * FROM tb_bidang"));
$jml_pendamping = mysqli_num_rows($koneksi->query("SELECT * FROM tb_pendamping"));
$jml_permohonan_magang = mysqli_num_rows($koneksi->query("SELECT * FROM tb_permohonan_magang WHERE status = 'Menunggu Verifikasi'"));

// Tahun yang akan ditampilkan
$tahunList = [2023, 2024, 2025];

// Inisialisasi array kosong untuk menyimpan data per tahun
$data_mahasiswa = [];
$data_siswa = [];

foreach ($tahunList as $tahun) {
  // Hitung Mahasiswa per tahun
  $query_mhs = $koneksi->query("
        SELECT COUNT(*) AS jumlah FROM tb_permohonan_magang
        JOIN tb_peserta ON tb_permohonan_magang.id_peserta = tb_peserta.id_peserta
        WHERE tb_peserta.status_peserta = 'Mahasiswa'
        AND YEAR(tb_permohonan_magang.tanggal_permohonan) = '$tahun'
    ");
  $data_mahasiswa[] = mysqli_fetch_assoc($query_mhs)['jumlah'];

  // Hitung Siswa per tahun
  $query_siswa = $koneksi->query("
        SELECT COUNT(*) AS jumlah FROM tb_permohonan_magang
        JOIN tb_peserta ON tb_permohonan_magang.id_peserta = tb_peserta.id_peserta
        WHERE tb_peserta.status_peserta = 'Siswa'
        AND YEAR(tb_permohonan_magang.tanggal_permohonan) = '$tahun'
    ");
  $data_siswa[] = mysqli_fetch_assoc($query_siswa)['jumlah'];
}
?>

<!-- Link CSS -->
<link href="dark/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
<link href="dark/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
<link href="dark/css/bootstrap.min.css" rel="stylesheet">
<link href="dark/css/style.css" rel="stylesheet">

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Selamat Datang, Anda Login Sebagai Admin</h6>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
          <!-- Summary Cards -->
          <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
              <i class="fa fa-chart-line fa-3x text-primary"></i>
              <div class="ms-3">
                <p class="mb-2">Data Bidang</p>
                <h6 class="mb-0"><?= number_format($jml_bidang); ?></h6>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
              <i class="fa fa-chart-bar fa-3x text-primary"></i>
              <div class="ms-3">
                <p class="mb-2">Data Pendamping Magang</p>
                <h6 class="mb-0"><?= number_format($jml_pendamping); ?></h6>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
              <i class="fa fa-chart-area fa-3x text-primary"></i>
              <div class="ms-3">
                <p class="mb-2">Permohonan Menunggu Verifikasi</p>
                <h6 class="mb-0"><?= number_format($jml_permohonan_magang); ?></h6>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Grafik -->
      <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
          <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary text-center rounded p-4">
              <h6 class="mb-4">Grafik Jumlah Mahasiswa Magang</h6>
              <canvas id="chartMahasiswa"></canvas>
            </div>
          </div>
          <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary text-center rounded p-4">
              <h6 class="mb-4">Grafik Jumlah Siswa Magang</h6>
              <canvas id="chartSiswa"></canvas>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const tahunLabels = <?= json_encode($tahunList); ?>;
  const dataMahasiswa = <?= json_encode($data_mahasiswa); ?>;
  const dataSiswa = <?= json_encode($data_siswa); ?>;

  new Chart(document.getElementById("chartMahasiswa").getContext('2d'), {
    type: 'bar',
    data: {
      labels: tahunLabels,
      datasets: [{
        label: "Mahasiswa",
        data: dataMahasiswa,
        backgroundColor: 'rgba(54, 162, 235, 0.7)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          stepSize: 1
        }
      }
    }
  });

  new Chart(document.getElementById("chartSiswa").getContext('2d'), {
    type: 'bar',
    data: {
      labels: tahunLabels,
      datasets: [{
        label: "Siswa",
        data: dataSiswa,
        backgroundColor: 'rgba(255, 206, 86, 0.7)',
        borderColor: 'rgba(255, 206, 86, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          stepSize: 1
        }
      }
    }
  });
</script>