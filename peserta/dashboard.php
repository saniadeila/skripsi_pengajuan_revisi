<?php

//koneksi ke database
include '../koneksi.php';

$ambil1 = $koneksi->query("SELECT * FROM tb_peserta");
$ambil2 = $koneksi->query("SELECT * FROM tb_peserta");
$ambil3 = $koneksi->query("SELECT * FROM tb_peserta");
$ambil4 = $koneksi->query("SELECT * FROM tb_peserta");
$ambil5 = $koneksi->query("SELECT * FROM tb_peserta");
$ambil6 = $koneksi->query("SELECT * FROM tb_peserta");

$jml_paketwisata = mysqli_num_rows($ambil1);
$jml_wisata = mysqli_num_rows($ambil2);
$jml_pemesanan = mysqli_num_rows($ambil3);
$jml_pembayaran = mysqli_num_rows($ambil4);
$jml_pembatalan = mysqli_num_rows($ambil5);
$jml_pelanggan = mysqli_num_rows($ambil6);

?>

<link href="dark/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
<link href="dark/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

<!-- Customized Bootstrap Stylesheet -->
<link href="dark/css/bootstrap.min.css" rel="stylesheet">

<!-- Template Stylesheet -->
<link href="dark/css/style.css" rel="stylesheet">

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-dark">Selamat Datang <?php echo $_SESSION['nama'] ?>, Anda Login Sebagai <?php echo $_SESSION['status_peserta'] ?> </h6>
  </div>

  <!-- Header tambahan: Visi dan Misi -->
  <div class="card-body py-3 mt-3 mb-4">
    <h5 class="font-weight-bold text-dark">Visi dan Misi DPPKBPM Kota Banjarmasin</h5>
    <p class="text-dark">
      <strong>Visi:</strong><br>
      Mewujudkan keluarga yang berkualitas dan masyarakat yang mandiri.
    </p>
    <p class="text-dark">
      <strong>Misi:</strong><br>
      1. Meningkatkan kualitas pemberdayaan Masyarakat.<br>
      2. Penguatan strategi pengendalian penduduk.<br>
      3. Meningkatkan kualitas ketahanan dan kesejahteraan keluarga berencana.
    </p>
  </div>

  <div class="card-body">

    <!-- Content Row -->
    <div class="row">
      <!-- <div>
        <div style="display: flex; justify-content: center;">
				<img style="width:45%; padding: 5px;" src="../images/login.png" alt="Logo">
				<img style="width:45%; padding: 5px;" src="../images/login.png" alt="Logo">
			</div>
      </div> -->

      <!-- <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jumlah Paket</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($jml_paketwisata, 0, ",", "."); ?></div>
              </div>
              <div class="col-auto">
                <i class="fas fa-calendar fa-2x text-gray-300"></i>
              </div>
            </div>
        	</div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
		    <div class="card border-left-success shadow h-100 py-2">
    		  <div class="card-body">
            <div class="row no-gutters align-items-center">
             	<div class="col mr-2">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Jumlah Wisata</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($jml_wisata, 0, ",", "."); ?></div>
              </div>
              <div class="col-auto">
                <i class="fas fa-calendar fa-2x text-gray-300"></i>
              </div>
            </div>
        	</div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pemesanan</div>
                <div class="row no-gutters align-items-center">
                  <div class="col-auto">
                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo number_format($jml_pemesanan, 0, ",", "."); ?></div>
                  </div>
                </div>
              </div>
              <div class="col-auto">
                <i class="fas fa-comments fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
          <div class="card-body">
              <div class="row no-gutters align-items-center">
              	<div class="col mr-2">
                	<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pembayaran</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($jml_pembayaran, 0, ",", "."); ?></div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                </div>
              </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pembatalan</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($jml_pembatalan, 0, ",", "."); ?></div>
              </div>
              <div class="col-auto">
                <i class="fas fa-calendar fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Pelanggan Daftar</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($jml_pelanggan, 0, ",", "."); ?></div>
              </div>
              <div class="col-auto">
                <i class="fas fa-calendar fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div> -->

    </div>
  </div>
</div>