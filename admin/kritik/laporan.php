<div style="display: flex; align-items: center; justify-content: flex-start; gap: 10px; margin-bottom: 15px;">
  <form action="index.php?page=laporan_kritik_saran_siap" method="post">
    <div class="input-group">
      <button type="button" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>
      <input type="month" class="form-control col-md-6" name="bulan" required>
      <div class="input-group-append">
        <button type="submit" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="fas fa-search"></i> Lihat Data</button>
      </div>
    </div>
  </form>
  <a target="_blank" href="kritik/cetak_semua.php" class="btn" style="font-weight: bold; background-color:#1685a9; color: #fff;">
    <i class="fas fa-print"></i> Cetak Semua Data
  </a>
</div>
<br>

<div class="card shadow mb-4">
  <div class="card-header py-3" style="background-color: #ff8f8f;">
    <h6 class="m-0 font-weight-bold" style="color:black;">Data Kritik dan Saran</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal Penyampaian</th>
            <th>NPM/ Nomor Induk</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jurusan</th>
            <th>Isi Kritik / Saran</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $nomor = 1;

          // Query untuk mengambil data kritik dan relasi peserta + permohonan magang
          $query = "
                        SELECT 
                            tb_kritik.*, 
                            tb_peserta.nama, 
                            tb_peserta.status_peserta, 
                            tb_permohonan_magang.nomor_kode, 
                            tb_permohonan_magang.prodi, 
                            tb_permohonan_magang.jurusan
                        FROM 
                            tb_kritik
                        JOIN 
                            tb_peserta ON tb_kritik.id_peserta = tb_peserta.id_peserta
                        JOIN 
                            tb_permohonan_magang ON tb_peserta.id_peserta = tb_permohonan_magang.id_peserta
                    ";

          $ambil = $koneksi->query($query) or die("Query error: " . $koneksi->error);

          while ($pecah = $ambil->fetch_assoc()) {
          ?>
            <tr>
              <td><?php echo $nomor++; ?></td>
              <td><?php echo tgl_indo($pecah['tanggal_kritik']); ?></td>
              <td><?php echo $pecah['nomor_kode']; ?></td>
              <td><?php echo $pecah['nama']; ?></td>
              <td><?php echo $pecah['prodi']; ?></td>
              <td><?php echo $pecah['jurusan']; ?></td>
              <td><?php echo $pecah['isi_kritik']; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>