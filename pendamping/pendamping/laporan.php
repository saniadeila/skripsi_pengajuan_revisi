<!-- <a href="index.php?page=tambah_permohonan_magang" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Permohonan Magang</a> -->
<a href="pendamping/cetak.php" target="_blank" class="btn btn-primary" name=""><i class="fas fa-print"></i>  Cetak</a>
&nbsp;

                <div style=" font-weight: bold; background-color: red; color: #fff;" class="btn">
                            <a href="index.php?page=laporan" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
                                Kembali
                            </a>
                        </div>
 <br><br>
<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Data Pendamping Magang</h6>
    </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Bidang</th>
            <th>Jabatan</th>
            <th>Telepon</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>

          </tr>
        </thead>
        <tbody>
          <?php $nomor=1; ?>
          <?php $ambil=$koneksi->query("SELECT * FROM tb_pendamping, tb_bidang where tb_pendamping.id_bidang = tb_bidang.id_bidang");?>
          <?php while($pecah = $ambil->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $pecah['nip']; ?></td>
            <td><?php echo $pecah['nama_pendamping']; ?></td>
            <td><?php echo $pecah['nama_bidang']; ?></td>
            <td><?php echo $pecah['jabatan']; ?></td>
            <td><?php echo $pecah['telepon']; ?></td>
            <td><?php echo $pecah['jenis_kelamin']; ?></td>
            <td><?php echo $pecah['alamat']; ?></td>
            
          </tr>
            <?php $nomor++; ?>
            <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>