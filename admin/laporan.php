<?php
// koneksi ke database
include '../koneksi.php';
?>

<link href="dark/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
<link href="dark/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
<link href="dark/css/bootstrap.min.css" rel="stylesheet">
<link href="dark/css/style.css" rel="stylesheet">

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">REKAP LAPORAN DATA</h6>
  </div>
  <div class="card-body">
    <div class="container-fluid pt-4 px-4">
      <div class="row g-4">

        <!-- <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_permohonan_magang" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
              <i class="fa fa-file-alt fa-3x text-primary"></i>
              <div class="ms-3">
                <h6 class="mb-0">Permohonan Magang</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div> -->

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_permohonan_diterima" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-check-circle fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Permohonan Diterima</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_permohonan_ditolak" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-times-circle fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Permohonan Ditolak</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_peserta_pendamping" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-users fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Peserta Magang Beserta Pendamping</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_peserta_penempatan" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-users fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Peserta Magang Berdasarkan Penempatan</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_kegiatan_magang" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-tasks fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Daftar Kegiatan <br> Peserta Magang</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_absensi_magang" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-calendar-check fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Daftar Hadir <br> Peserta Magang</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_nilai_peserta" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-star fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Nilai Peserta Magang</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_kritik_saran" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-comment-dots fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Kritik dan Saran</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-sm-6 col-xl-4">
          <a href="index.php?page=laporan_bantuan_emergency" style="text-decoration: none;">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-start p-4">
              <i class="fa fa-exclamation-triangle fa-3x text-primary me-3"></i>
              <div>
                <h6 class="mb-0">Bantuan Emergency</h6>
                <p class="mb-2">Lihat Data</p>
              </div>
            </div>
          </a>
        </div>

      </div>
    </div>
  </div>
</div>