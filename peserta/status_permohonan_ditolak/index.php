<!-- <a href="index.php?page=tambah_permohonan_magang" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Permohonan Magang</a> -->
<!-- <a href="cetakbus.php" target="_blank" class="btn btn-secondary" name=""><i class="fas fa-print"></i>  Export PDF</a> -->
 <br><br>
<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Status Permohonan Magang</h6>
    </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal Pengajuan</th>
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
            <th>Telepon</th>
            <th>Program Studi</th>
            <th>Jurusan</th>
            <th>Status Permohonan</th>
            <th>Keterangan</th>
            
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $nomor=1; ?>
          <?php 
          $id_peserta = $_SESSION['id_peserta'];
          $ambil=$koneksi->query("SELECT * FROM tb_permohonan_magang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_peserta = '$id_peserta' AND tb_permohonan_magang.status != 'Menunggu Verifikasi'");?>

          <?php while($pecah = $ambil->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo tgl_indo($pecah['tanggal_permohonan']); ?></td>
            <td><?php echo $pecah['nomor_kode']; ?></td>
            <td><?php echo $pecah['nama']; ?></td>
            <td><?php echo $pecah['telepon']; ?></td>
            <td><?php echo $pecah['prodi']; ?></td>
            <td><?php echo $pecah['jurusan']; ?></td>
            <td><?php echo $pecah['status']; ?></td>
            <td><?php echo $pecah['keterangan']; ?></td>
            <td>
              
              <a href="index.php?page=detail_status_permohonan&id=<?php echo $pecah['id_permohonan']?>" class="btn btn-primary"><i class="fas fa-eye"></i></a>
              
            </td>
          </tr>
            <?php $nomor++; ?>
            <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>