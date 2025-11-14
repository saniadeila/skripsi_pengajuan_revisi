<?php
$id_peserta2 = $_SESSION['id_peserta'];
$ambil2 = $koneksi->query("SELECT * FROM tb_peserta WHERE id_peserta='$id_peserta2'");
$pecah2 = $ambil2->fetch_assoc();

?>

<?php
$status_sekarang = $pecah2['status_sekarang'];
if ($status_sekarang == 'Sedang Magang') { ?>

  <a href="index.php?page=tambah_absensi" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Absensi Magang</a>

  <br><br>
<?php } ?>

<div class="row align-items-center mb-3">
  <div class="col-md-auto d-flex align-items-center">
    <form action="index.php?page=laporan_absensi_siap" method="post" class="d-flex align-items-center gap-2">
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text" style="font-weight: bold; background-color:#1685a9; color: #fff;">Tanggal Mulai</span>
        </div>
        <input type="date" class="form-control" name="tgl1" required>
      </div>
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text">s/d</span>
        </div>
        <input type="date" class="form-control" name="tgl2" required>
        <div class="input-group-append">
          <button type="submit" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">
            <i class="fas fa-search"></i> Lihat Data
          </button>
        </div>
      </div>
    </form>
  </div>
  <div class="col-md-auto mt-2 mt-md-0">
    <a target="_blank" href="absensi/cetak_semua.php" class="btn" style="font-weight: bold; background-color:#1685a9; color: #fff;">
      <i class="fas fa-print"></i> Cetak Semua Data
    </a>
  </div>
</div>
<br>

<div class="card shadow mb-4">
  <div class="card-header py-3" style="background-color: #ff8f8f;">
    <h6 class="m-0 font-weight-bold " style="color:black;">Data Absensi Magang</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <?php
            $status_peserta = $_SESSION['status_peserta'];
            if ($status_peserta == 'Siswa') { ?>
              <th>Nomor Induk</th>
            <?php } ?>
            <?php
            $status_peserta = $_SESSION['status_peserta'];
            if ($status_peserta == 'Mahasiswa') { ?>
              <th>NPM</th>
            <?php } ?>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jurusan</th>
            <th>Bidang</th>
            <th>Status Absensi</th>
            <th>Keterangan</th>

            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $nomor = 1; ?>
          <?php
          $id_peserta = $_SESSION['id_peserta'];
          $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_absensi, tb_bidang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_absensi.id_peserta = tb_peserta.id_peserta AND tb_absensi.id_peserta = '$id_peserta'  ORDER BY tb_absensi.tanggal_absensi ASC"); ?>

          <?php while ($pecah = $ambil->fetch_assoc()) { ?>
            <tr>
              <td><?php echo $nomor; ?></td>
              <td><?php echo tgl_indo($pecah['tanggal_absensi']); ?></td>
              <td><?php echo $pecah['nomor_kode']; ?></td>
              <td><?php echo $pecah['nama']; ?></td>
              <td><?php echo $pecah['prodi']; ?></td>
              <td><?php echo $pecah['jurusan']; ?></td>
              <td><?php echo $pecah['nama_bidang']; ?></td>
              <td>
                <?php
                $absensi = $pecah['absensi'];
                $btnClass = 'btn btn-sm'; // Default kecil

                if ($absensi == 'Hadir') {
                  $btnClass .= ' btn-primary';
                } elseif ($absensi == 'Izin') {
                  $btnClass .= ' btn-warning';
                } elseif ($absensi == 'Tanpa Keterangan') {
                  $btnClass .= ' btn-danger';
                } else {
                  $btnClass .= ' btn-secondary'; // fallback jika tidak dikenali
                }
                ?>
                <span class="<?php echo $btnClass; ?>">
                  <?php echo $absensi; ?>
                </span>
              </td>


              <td><?php echo $pecah['keterangan']; ?></td>

              <td>

                <a href="index.php?page=detail_absensi&id=<?php echo $pecah['id_absensi'] ?>" class="btn btn-primary"><i class="fas fa-eye"></i></a>

                <?php
                $status_sekarang = $pecah2['status_sekarang'];
                if ($status_sekarang == 'Sedang Magang') { ?>

                  <a href="index.php?page=ubah_absensi&id=<?php echo $pecah['id_absensi'] ?>" class="btn btn-warning"><i class="fas fa-pen"></i></a>

                  <a href="index.php?page=hapus_absensi&id=<?php echo $pecah['id_absensi'] ?>" class="btn-danger btn"><i class="fas fa-trash"></i></a>

                <?php } ?>

              </td>
            </tr>
            <?php $nomor++; ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>