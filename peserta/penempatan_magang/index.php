<!-- <a href="index.php?page=tambah_penempatan_magang" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Penempatan Magang</a> -->
<!-- <a href="cetakbus.php" target="_blank" class="btn btn-secondary" name=""><i class="fas fa-print"></i>  Export PDF</a> -->
 <br><br>
<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Data Penempatan Magang</h6>
    </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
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
            <th>Bidang</th>
            <th>Pendamping</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Status Magang</th>

            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $nomor=1; ?>
          <?php 
          $id_peserta = $_SESSION['id_peserta'];
          $ambil=$koneksi->query("SELECT * FROM tb_permohonan_magang, tb_penempatan_magang, tb_pendamping, tb_peserta, tb_bidang where tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_pendamping.id_pendamping = tb_penempatan_magang.id_pendamping AND tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_bidang.id_bidang = tb_permohonan_magang.id_bidang AND tb_peserta.id_peserta = '$id_peserta'");?>

          <?php while($pecah = $ambil->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $nomor; ?></td>
            
            <td><?php echo $pecah['nomor_kode']; ?></td>
            <td><?php echo $pecah['nama']; ?></td>
            <td><?php echo $pecah['telepon']; ?></td>
            <td><?php echo $pecah['prodi']; ?></td>
            <td><?php echo $pecah['jurusan']; ?></td>
            <td><?php echo $pecah['nama_bidang']; ?></td>
            <td><?php echo $pecah['nama_pendamping']; ?></td>
            <td><?php echo tgl_indo($pecah['tanggal_mulai']); ?></td>
            <td><?php echo tgl_indo($pecah['tanggal_selesai']); ?></td>
            <td><?php echo $pecah['status_magang']; ?></td>
            <td>
              
              <a href="index.php?page=detail_penempatan_magang&id=<?php echo $pecah['id_penempatan']?>" class="btn btn-primary"><i class="fas fa-eye"></i></a>

               
            <!-- <a href="index.php?page=ubah_penempatan_magang&id=<?php echo $pecah['id_penempatan']?>" class="btn btn-warning"><i class="fas fa-check"></i></a>

              <a href="index.php?page=hapus_penempatan_magang&id=<?php echo $pecah['id_penempatan']?>" class="btn-danger btn"><i class="fas fa-trash"></i></a> -->

              
            </td>
          </tr>
            <?php $nomor++; ?>
            <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>