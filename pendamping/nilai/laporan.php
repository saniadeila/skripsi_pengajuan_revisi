<div style="display: flex; align-items: center; justify-content: flex-start; gap: 10px; margin-bottom: 15px;">
  <form action="index.php?page=laporan_nilai_peserta_siap" method="post">
    <div class="input-group">
      <button type="button" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>
      <input type="month" class="form-control col-md-6" name="bulan" required>
      <div class="input-group-append">
        <button type="submit" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="fas fa-search"></i> Lihat Data</button>
      </div>
    </div>
  </form>
  <a target="_blank" href="nilai/cetak_semua.php" class="btn" style="font-weight: bold; background-color:#1685a9; color: #fff;">
    <i class="fas fa-print"></i> Cetak Semua Data
  </a>
</div>
<br>

<div class="card shadow mb-4">
  <div class="card-header py-3" style="background-color: #ff8f8f;">
    <h6 class="m-0 font-weight-bold " style="color:black;">Data Penilaian Magang</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Nilai</th>
                        <th>Nama Peserta</th>
                        <th>Sikap & Sopan Santun</th>
                        <th>Kedisiplinan</th>
                        <th>Kesungguhan</th>
                        <th>Kemampuan Bekerja Sendiri</th>
                        <th>Kemampuan Bekerja Sama</th>
                        <th>Ketelitian</th>
                        <th>Kemampuan Mengemukakan Pendapat</th>
                        <th>Kemampuan Menyerap Hal Baru</th>
                        <th>Inisiatif & Kreativitas</th>
                        <th>Kepuasan Pemberi Kerja</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nomor = 1;
                    // Mengambil semua data yang diperlukan dari tabel yang berelasi
                    $ambil = $koneksi->query("SELECT *
                        FROM tb_nilai tn
                        JOIN tb_peserta tp ON tn.id_peserta = tp.id_peserta");
                    ?>

                    <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $nomor; ?></td>
                            <td><?php echo $pecah['tanggal_nilai']; ?></td>
                            <td><?php echo $pecah['nama']; ?></td>
                            <td><?php echo $pecah['sikap_sopansantun']; ?></td>
                            <td><?php echo $pecah['kedisiplinan']; ?></td>
                            <td><?php echo $pecah['kesungguhan']; ?></td>
                            <td><?php echo $pecah['kemampuan_bekerja_sendiri']; ?></td>
                            <td><?php echo $pecah['kemampuan_bekerja_sama']; ?></td>
                            <td><?php echo $pecah['ketelitian']; ?></td>
                            <td><?php echo $pecah['kemampuan_mengemukakan_pendapat']; ?></td>
                            <td><?php echo $pecah['kemampuan_menyerap_hal_baru']; ?></td>
                            <td><?php echo $pecah['inisiatif_kreativitas']; ?></td>
                            <td><?php echo $pecah['kepuasan_pemberi_kerja']; ?></td>
                            <td><?php echo $pecah['keterangan']; ?></td>
                        </tr>
            <?php $nomor++; ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>