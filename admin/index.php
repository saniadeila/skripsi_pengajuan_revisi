<?php
session_start();
//koneksi ke database
include '../koneksi.php';
if (!isset($_SESSION['username'])) {
  echo "<script>alert('Anda harus login');</script>";
  echo "<script>location='login.php';</script>";
  exit();
}

$ambil = $koneksi->query("SELECT * FROM tb_peserta");
$num = mysqli_num_rows($ambil);
?>


<?php
function tgl_indo($tanggal)
{
  $bulan = array(
    1 =>   'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
  );
  $pecahkan = explode('-', $tanggal);

  // variabel pecahkan 0 = tanggal
  // variabel pecahkan 1 = bulan
  // variabel pecahkan 2 = tahun

  return $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
} ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <!-- favicon -->
  <title>DPPKBPM Kota Banjarmasin</title>
  <link rel="shortcut icon" href="../images/logo-bjm.png" />
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <link href="css/sb-admin-2.min.css" rel="stylesheet">
  <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul style="background-color:rgb(111, 47, 47);;" class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon">
          <img style="width: 90%;" src="../images/dp.png" alt="Logo">
        </div>
      </a>

      <li class="nav-item" style="color:black;">
        <a class="nav-link" href="index.php"><i class="fas fa-home mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Dashboard</span></a>
      </li>

      <li class="nav-item" style="color:black;">
        <a class="nav-link" href="index.php?page=ubahprofil&id=<?php echo $_SESSION['id_user'] ?>"><i class="fas fa-user mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Profil Saya</span></a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider my-0" style="color:black;">

      <li class="nav-item" style="color:white;">
        <span class="nav-link mr-2 font-weight-bold" style="color: white; font-size: .85rem">Data Master</span>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=user"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Data User</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=bidang"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Data Bidang</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=pendamping"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Pendamping Magang</span></a>
      </li>



      <hr class="sidebar-divider my-0" style="color:black;">


      <li class="nav-item" style="color:white;">
        <span class="nav-link mr-2 font-weight-bold" style="color: white; font-size: .85rem">Manajemen Data</span>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=permohonan_magang"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Permohonan Magang</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=permohonan_diterima"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Permohonan Diterima</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=permohonan_ditolak"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Permohonan Ditolak</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=penempatan_magang"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Penempatan Magang</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=absensi"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Absensi Magang</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=kegiatan_magang"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Kegiatan Magang</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=nilai"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Penilaian Magang</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=kritik"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Kritik & Saran</span></a>
      </li>

      <li class="nav-item" style="color:white; margin-top:-20px;">
        <a class="nav-link" href="index.php?page=panik"><i class="fas fa-circle mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Bantuan Emergency</span></a>
      </li>


      <!-- Nav Item - Laporan -->
      <hr class="sidebar-divider my-0" style="color:black;">
      <li class="nav-item">
        <a class="nav-link active text-white" href="index.php?page=laporan"> <i class="fas fa-fw fa-file mr-2" style="color: white;"></i>
          <span style="color:white;" class="font-weight-bold">Laporan</span></a>
      </li>

      <hr class="sidebar-divider my-0" style="color:black;">


      <hr class="sidebar-divider my-0" style="color:white;">


      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>
    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav style="background-color: #ff8383;" class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            

            <!-- Nav Item - User Information -->

            

            <li class="nav-item dropdown no-arrow mx-1">
    <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-bell fa-fw" style="color: black;"></i>
        <?php
        // Mengambil data dari tb_permohonan_magang dengan status "Menunggu Verifikasi"
        $ambil_notif = $koneksi->query("SELECT * FROM tb_permohonan_magang WHERE status = 'Menunggu Verifikasi'");
        $notif = mysqli_num_rows($ambil_notif);
        if ($notif > 0) {
        ?>
            <span class="badge badge-primary badge-counter"><?php echo $notif ?></span>
        <?php } ?>
    </a>
    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
        <h6 class="dropdown-header">
            Pemberitahuan
        </h6>
        <?php
        if ($notif > 0) {
            while ($pecah_notif = $ambil_notif->fetch_assoc()) {
        ?>
                <a class="dropdown-item d-flex align-items-center" href="index.php?page=permohonan_magang">
                    <div class="mr-3">
                        <div class="icon-circle bg-primary">
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-500">
                            <?php
                            // Mengambil tanggal pengajuan dari database dan memformatnya
                            echo tgl_indo(date('Y-m-d', strtotime($pecah_notif['tanggal_permohonan'])));
                            ?>
                        </div>
                        <!-- <span class="font-weight-bold">
                            Permohonan baru dari <?php echo $pecah_notif['nama_peserta']; ?>
                        </span> -->
                    </div>
                </a>
        <?php }
        } else { ?>
            <span class="dropdown-item text-center small text-gray-500">Tidak ada notifikasi baru</span>
        <?php } ?>
        <a class="dropdown-item text-center small text-gray-500" href="index.php?page=permohonan_magang">Tampilkan Semua Permohonan</a>
    </div>
</li>

<div class="topbar-divider d-none d-sm-block"></div>

<li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span style="color:black;" class="mr-2 d-none d-lg-inline font-weight-bold">Hei, <?php echo $_SESSION['username'] ?> </span>
                <i style="color:black;" class="fas fa-user"></i>
              </a>
              
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="index.php?page=logout">
                  <i style="color:black;" class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>
                  <span style="color:black;">Logout</span>
                </a>
              </div>
            </li>

          </ul>
        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"></h1>
          </div>

          <!-- Content Row -->
          <div class="row"></div>
          <section>
            <div class="content">
              <div class="block-header">
                <?php
                if (isset($_GET['page'])) {
                  if ($_GET['page'] == "profil") {
                    include 'profil.php?';
                  } elseif ($_GET['page'] == "ubahprofil") {
                    include 'ubahprofil.php';
                  } elseif ($_GET['page'] == "user") {
                    include 'user/index.php';
                  } elseif ($_GET['page'] == "tambah_user") {
                    include 'user/tambah.php';
                  } elseif ($_GET['page'] == "detail_user") {
                    include 'user/detail.php';
                  } elseif ($_GET['page'] == "ubah_user") {
                    include 'user/ubah.php';
                  } elseif ($_GET['page'] == "hapus_user") {
                    include 'user/hapus.php';
                  } elseif ($_GET['page'] == "bidang") {
                    include 'bidang/index.php';
                  } elseif ($_GET['page'] == "tambah_bidang") {
                    include 'bidang/tambah.php';
                  } elseif ($_GET['page'] == "detail_bidang") {
                    include 'bidang/detail.php';
                  } elseif ($_GET['page'] == "ubah_bidang") {
                    include 'bidang/ubah.php';
                  } elseif ($_GET['page'] == "hapus_bidang") {
                    include 'bidang/hapus.php';
                  } elseif ($_GET['page'] == "pendamping") {
                    include 'pendamping/index.php';
                  } elseif ($_GET['page'] == "tambah_pendamping") {
                    include 'pendamping/tambah.php';
                  } elseif ($_GET['page'] == "detail_pendamping") {
                    include 'pendamping/detail.php';
                  } elseif ($_GET['page'] == "ubah_pendamping") {
                    include 'pendamping/ubah.php';
                  } elseif ($_GET['page'] == "hapus_pendamping") {
                    include 'pendamping/hapus.php';
                  } elseif ($_GET['page'] == "permohonan_magang") {
                    include 'permohonan_magang/index.php';
                  } elseif ($_GET['page'] == "tambah_permohonan_magang") {
                    include 'permohonan_magang/tambah.php';
                  } elseif ($_GET['page'] == "detail_permohonan_magang") {
                    include 'permohonan_magang/detail.php';
                  } elseif ($_GET['page'] == "ubah_permohonan_magang") {
                    include 'permohonan_magang/ubah.php';
                  } elseif ($_GET['page'] == "hapus_permohonan_magang") {
                    include 'permohonan_magang/hapus.php';
                  } elseif ($_GET['page'] == "surat_permohonan_magang") {
                    include 'permohonan_magang/surat_magang.php';
                  } elseif ($_GET['page'] == "permohonan_diterima") {
                    include 'permohonan_diterima/index.php';
                  } elseif ($_GET['page'] == "tambah_permohonan_diterima") {
                    include 'permohonan_diterima/tambah.php';
                  } elseif ($_GET['page'] == "detail_permohonan_diterima") {
                    include 'permohonan_diterima/detail.php';
                  } elseif ($_GET['page'] == "ubah_permohonan_diterima") {
                    include 'permohonan_diterima/ubah.php';
                  } elseif ($_GET['page'] == "hapus_permohonan_diterima") {
                    include 'permohonan_diterima/hapus.php';
                  } elseif ($_GET['page'] == "permohonan_ditolak") {
                    include 'permohonan_ditolak/index.php';
                  } elseif ($_GET['page'] == "tambah_permohonan_ditolak") {
                    include 'permohonan_ditolak/tambah.php';
                  } elseif ($_GET['page'] == "detail_permohonan_ditolak") {
                    include 'permohonan_ditolak/detail.php';
                  } elseif ($_GET['page'] == "ubah_permohonan_ditolak") {
                    include 'permohonan_ditolak/ubah.php';
                  } elseif ($_GET['page'] == "hapus_permohonan_ditolak") {
                    include 'permohonan_ditolak/hapus.php';
                  } elseif ($_GET['page'] == "penempatan_magang") {
                    include 'penempatan_magang/index.php';
                  } elseif ($_GET['page'] == "tambah_penempatan_magang") {
                    include 'penempatan_magang/tambah.php';
                  } elseif ($_GET['page'] == "detail_penempatan_magang") {
                    include 'penempatan_magang/detail.php';
                  } elseif ($_GET['page'] == "ubah_penempatan_magang") {
                    include 'penempatan_magang/ubah.php';
                  } elseif ($_GET['page'] == "hapus_penempatan_magang") {
                    include 'penempatan_magang/hapus.php';
                  } elseif ($_GET['page'] == "kegiatan_magang") {
                    include 'kegiatan_magang/index.php';
                  } elseif ($_GET['page'] == "tambah_kegiatan_magang") {
                    include 'kegiatan_magang/tambah.php';
                  } elseif ($_GET['page'] == "detail_kegiatan_magang") {
                    include 'kegiatan_magang/detail.php';
                  } elseif ($_GET['page'] == "ubah_kegiatan_magang") {
                    include 'kegiatan_magang/ubah.php';
                  } elseif ($_GET['page'] == "hapus_kegiatan_magang") {
                    include 'kegiatan_magang/hapus.php';
                  } elseif ($_GET['page'] == "absensi") {
                    include 'absensi/index.php';
                  } elseif ($_GET['page'] == "tambah_absensi") {
                    include 'absensi/tambah.php';
                  } elseif ($_GET['page'] == "detail_absensi") {
                    include 'absensi/detail.php';
                  } elseif ($_GET['page'] == "ubah_absensi") {
                    include 'absensi/ubah.php';
                  } elseif ($_GET['page'] == "hapus_absensi") {
                    include 'absensi/hapus.php';
                  } elseif ($_GET['page'] == "nilai") {
                    include 'nilai/index.php';
                  } elseif ($_GET['page'] == "tambah_nilai") {
                    include 'nilai/tambah.php';
                  } elseif ($_GET['page'] == "detail_nilai") {
                    include 'nilai/detail.php';
                  } elseif ($_GET['page'] == "ubah_nilai") {
                    include 'nilai/ubah.php';
                  } elseif ($_GET['page'] == "hapus_nilai") {
                    include 'nilai/hapus.php';
                  } elseif ($_GET['page'] == "kritik") {
                    include 'kritik/index.php';
                  } elseif ($_GET['page'] == "tambah_kritik") {
                    include 'kritik/tambah.php';
                  } elseif ($_GET['page'] == "detail_kritik") {
                    include 'kritik/detail.php';
                  } elseif ($_GET['page'] == "ubah_kritik") {
                    include 'kritik/ubah.php';
                  } elseif ($_GET['page'] == "hapus_kritik") {
                    include 'kritik/hapus.php';
                  } elseif ($_GET['page'] == "panik") {
                    include 'panik/index.php';
                  } elseif ($_GET['page'] == "tambah_panik") {
                    include 'panik/tambah.php';
                  } elseif ($_GET['page'] == "detail_panik") {
                    include 'panik/detail.php';
                  } elseif ($_GET['page'] == "ubah_panik") {
                    include 'panik/ubah.php';
                  } elseif ($_GET['page'] == "hapus_panik") {
                    include 'panik/hapus.php';
                  } elseif ($_GET['page'] == "logout") {
                    include 'logout.php';
                  } elseif ($_GET['page'] == "ttd") {
                    include 'ttd/index.php';
                  } elseif ($_GET['page'] == "ubah_ttd") {
                    include 'ttd/ubah.php';
                  } elseif ($_GET['page'] == "laporan") {
                    include 'laporan.php';
                  } elseif ($_GET['page'] == "laporan_permohonan_magang") {
                    include 'permohonan_magang/laporan.php';
                  } elseif ($_GET['page'] == "laporan_permohonan_magang_siap") {
                    include 'permohonan_magang/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_permohonan_diterima") {
                    include 'permohonan_diterima/laporan.php';
                    
                  } elseif ($_GET['page'] == "laporan_permohonan_diterima_siap") {
                    include 'permohonan_diterima/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_permohonan_ditolak") {
                    include 'permohonan_ditolak/laporan.php';
                  } elseif ($_GET['page'] == "laporan_permohonan_ditolak_siap") {
                    include 'permohonan_ditolak/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_kegiatan_magang") {
                    include 'kegiatan_magang/laporan.php';
                  } elseif ($_GET['page'] == "laporan_kegiatan_magang_siap") {
                    include 'kegiatan_magang/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_absensi_magang") {
                    include 'absensi/laporan.php';
                  } elseif ($_GET['page'] == "laporan_absensi_magang_siap") {
                    include 'absensi/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_nilai_peserta") {
                    include 'nilai/laporan.php';
                  } elseif ($_GET['page'] == "laporan_nilai_peserta_siap") {
                    include 'nilai/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_kritik_saran") {
                    include 'kritik/laporan.php';
                  } elseif ($_GET['page'] == "laporan_kritik_saran_siap") {
                    include 'kritik/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_bantuan_emergency") {
                    include 'panik/laporan.php';
                  } elseif ($_GET['page'] == "laporan_bantuan_emergency_siap") {
                    include 'panik/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_peserta_pendamping") {
                    include 'peserta_pendamping/laporan.php';
                  } elseif ($_GET['page'] == "laporan_peserta_pendamping_siap") {
                    include 'peserta_pendamping/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_peserta_penempatan") {
                    include 'peserta_penempatan/laporan.php';
                  } elseif ($_GET['page'] == "laporan_peserta_penempatan_siap") {
                    include 'peserta_penempatan/laporan_siap.php';

                  } elseif ($_GET['page'] == "laporan_magang_perbulan") {
                    include 'penempatan_magang/laporan_perbulan.php';
                  } elseif ($_GET['page'] == "laporan_magang_perbulan_siap") {
                    include 'penempatan_magang/laporan_perbulan_siap.php';
                  } elseif ($_GET['page'] == "laporan_magang_pertahun") {
                    include 'penempatan_magang/laporan_pertahun.php';
                  } elseif ($_GET['page'] == "laporan_magang_pertahun_siap") {
                    include 'penempatan_magang/laporan_pertahun_siap.php';
                  } elseif ($_GET['page'] == "laporan_pendamping") {
                    include 'pendamping/laporan.php';
                  } elseif ($_GET['page'] == "laporan_magang_perjenis") {
                    include 'penempatan_magang/laporan_perjenis.php';
                  } elseif ($_GET['page'] == "laporan_magang_perjenis_siap") {
                    include 'penempatan_magang/laporan_perjenis_siap.php';
                  }
                } else {
                  include 'dashboard.php';
                }
                ?>
              </div>
            </div>
          </section>




          <!-- Footer -->
          <footer class="sticky-footer bg-white">
            <div class="container my-auto">
              <div class="copyright text-center my-auto">
                <span>Copyright &copy; Sania Deila Puspita - 2110020024
                </span>
              </div>
            </div>
          </footer>
          <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

      </div>
      <!-- End of Page Wrapper -->


      <!-- Scroll to Top Button-->
      <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
      </a>



      <!-- jQuery -->
      <!-- Bootstrap core JavaScript-->
      <script src="vendor/jquery/jquery.min.js"></script>
      <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

      <!-- Core plugin JavaScript-->
      <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

      <!-- Custom scripts for all pages-->
      <script src="js/sb-admin-2.min.js"></script>

      <!-- Page level plugins -->
      <script src="vendor/chart.js/Chart.min.js"></script>

      <!-- Page level custom scripts -->
      <script src="js/demo/chart-area-demo.js"></script>
      <script src="js/demo/chart-pie-demo.js"></script>



      <!-- Page level plugins -->
      <script src="vendor/datatables/jquery.dataTables.min.js"></script>
      <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

      <!-- Page level custom scripts -->
      <script src="js/demo/datatables-demo.js"></script>
      <script src="js/demo/chart-bar-demo.js"></script>

      <!-- Select2 -->
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

      <!-- Tema Bootstrap (opsional, tapi kamu pakai Bootstrap jadi bagus digunakan) -->
      <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />

      <script>
        $(document).ready(function() {
          $('#agama').select2({
            theme: 'bootstrap4',
            placeholder: "--Pilih Agama--",
            allowClear: true,
            width: 'resolve' // lebih aman daripada '100%'
          });
        });
      </script>

</body>
<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
<script src="js/custom-script.js"></script>

</html>