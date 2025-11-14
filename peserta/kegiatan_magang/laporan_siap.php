<?php
$id_peserta2 = $_SESSION['id_peserta'];
$ambil2 = $koneksi->query("SELECT * FROM tb_peserta WHERE id_peserta='$id_peserta2'");
$pecah2 = $ambil2->fetch_assoc();

?>

<?php
$tgl1 = $_POST['tgl1'];
$tgl2 = $_POST['tgl2'];

?>

<div class="row align-items-center mb-3">
  <div class="col-md-auto d-flex align-items-center">
    <form target="_blank" action="kegiatan_magang/cetak.php" method="post" class="d-flex align-items-center gap-2">
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text" style="font-weight: bold; background-color:#1685a9; color: #fff;">Tanggal Mulai</span>
        </div>
        <input type="hidden" class="form-control" name="tgl1" value="<?php echo $tgl1; ?>" required>
        <input type="text" class="form-control" value="<?php echo tgl_indo($tgl1); ?>" required>
      </div>
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text">s/d</span>
        </div>
        <input type="hidden" class="form-control" name="tgl2" value="<?php echo $tgl2; ?>" required>
        <input type="text" class="form-control" value="<?php echo tgl_indo($tgl2); ?>" required>
        <div class="input-group-append">
          <button type="submit" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">
            <i class="fas fa-print"></i> Cetak
          </button>
        </div>
      </div>
    </form>
  </div>
  <div style=" font-weight: bold; background-color: red; color: #fff;" class="btn">
    <a href="index.php?page=kegiatan_magang" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
      Kembali
    </a>
  </div>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3" style="background-color: #ff8f8f;">
    <h6 class="m-0 font-weight-bold " style="color:black;">Data Kegiatan Harian Magang</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal Kegiatan</th>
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
            <th>Kegiatan</th>
            <th>Bukti Kegiatan</th>

          </tr>
        </thead>
        <tbody>
          <?php $nomor = 1; ?>
          <?php
          $id_peserta = $_SESSION['id_peserta'];
          $tgl1 = $_POST['tgl1'];
          $tgl2 = $_POST['tgl2'];
          $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_kegiatan_magang, tb_bidang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_kegiatan_magang.id_peserta = tb_peserta.id_peserta AND tb_kegiatan_magang.id_peserta = '$id_peserta' AND tb_kegiatan_magang.tanggal_kegiatan BETWEEN '$tgl1' AND '$tgl2'  ORDER BY tb_kegiatan_magang.tanggal_kegiatan ASC"); ?>

          <?php while ($pecah = $ambil->fetch_assoc()) { ?>
            <tr>
              <td><?php echo $nomor; ?></td>
              <td><?php echo tgl_indo($pecah['tanggal_kegiatan']); ?></td>
              <td><?php echo $pecah['nomor_kode']; ?></td>
              <td><?php echo $pecah['nama']; ?></td>
              <td><?php echo $pecah['prodi']; ?></td>
              <td><?php echo $pecah['jurusan']; ?></td>
              <td><?php echo $pecah['nama_bidang']; ?></td>
              <td><?php echo $pecah['kegiatan']; ?></td>
              <td>
                <?php if (!empty($pecah['bukti'])): ?>
                  <a href="javascript:void(0);"
                    class="btn btn-primary btn-sm"
                    onclick="showBukti('../bukti/<?php echo $pecah['bukti']; ?>')">
                    Lihat Bukti
                  </a>
                <?php else: ?>
                  <span class="text-danger">Bukti tidak tersedia</span>
                <?php endif; ?>
              </td>

            </tr>
            <?php $nomor++; ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Popup -->
<div id="buktiModal" style="display:none; position:fixed; top:10%; left:50%; transform:translateX(-50%);
                             background:#fff; padding:20px; box-shadow:0px 0px 10px rgba(0,0,0,0.5); z-index:1000;">
  <span onclick="closeModal()" style="cursor:pointer; float:right; font-size:20px;">&times;</span>
  <img id="buktiImage" src="" alt="Bukti Kegiatan" style="max-width:100%; height:auto;">
</div>

<!-- Overlay Latar Belakang -->
<div id="buktiOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
                             background-color:rgba(0, 0, 0, 0.5); z-index:999;"></div>


<script>
  function showBukti(imagePath) {
    document.getElementById("buktiOverlay").style.display = "block";
    document.getElementById("buktiModal").style.display = "block";
    document.getElementById("buktiImage").src = imagePath;
  }

  function closeModal() {
    document.getElementById("buktiOverlay").style.display = "none";
    document.getElementById("buktiModal").style.display = "none";
    document.getElementById("buktiImage").src = "";
  }
</script>