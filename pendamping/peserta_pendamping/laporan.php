<div style="display: flex; align-items: center; justify-content: flex-start; gap: 10px; margin-bottom: 15px;">


  <form action="index.php?page=laporan_peserta_pendamping_siap" method="post">
    <div class="input-group">
      <button type="button" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Nama Pendamping</button>
      <select name="id_pendamping" id="nama_pendamping_select" class="form-control" style="border-radius: 0;" required>
        <option value="">-- Pilih --</option>
        <?php
        // Query untuk mengambil data pendamping dari tb_pendamping
        $query_pendamping = "SELECT id_pendamping, nama_pendamping, jabatan FROM tb_pendamping ORDER BY nama_pendamping ASC";
        $result_pendamping = $koneksi->query($query_pendamping);

        // Periksa jika query berhasil dieksekusi
        if ($result_pendamping) {
          // Loop untuk menampilkan setiap pendamping sebagai opsi
          while ($data_pendamping = $result_pendamping->fetch_assoc()) {
        ?>
            <option value="<?php echo htmlspecialchars($data_pendamping['id_pendamping']); ?>">
              <?php echo htmlspecialchars($data_pendamping['nama_pendamping']); ?> (Jabatan : <?php echo htmlspecialchars($data_pendamping['jabatan']); ?>)
            </option>
        <?php
          }
          // Bebaskan hasil query
          $result_pendamping->free();
        } else {
          // Tampilkan pesan error jika query gagal
          echo "<option value=''>Error: Gagal memuat data pendamping.</option>";
          error_log("Error fetching pendamping data: " . $koneksi->error); // Log error untuk debugging
        }
        ?>
      </select>
      <div class="input-group-append">
        <button type="submit" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="fas fa-search"></i> Lihat Data</button>
      </div>
    </div>
  </form>

  <a target="_blank" href="peserta_pendamping/cetak_semua.php" class="btn" style="font-weight: bold; background-color:#1685a9; color: #fff;">
    <i class="fas fa-print"></i> Cetak Semua Data
  </a>
</div>
<br>
<div class="card shadow mb-4">
  <div class="card-header py-3" style="background-color: #ff8f8f;">
    <h6 class="m-0 font-weight-bold " style="color:black;">Data Permohonan Magang</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Peserta</th>
            <th>Instansi</th>
            <th>Periode Magang</th>
            <th>Status Magang</th>
            <th>Nama Pendamping</th>
            <th>Jabatan Pendamping</th>

          </tr>
        </thead>
        <tbody>
          <?php $nomor = 1; ?>
          <?php
          $ambil = $koneksi->query("
                      SELECT
                          tp.nama AS nama_peserta,
                          tp.instansi,
                          tppm.tanggal_mulai,
                          tppm.tanggal_selesai,
                          tppm.status_magang,
                          tpen.nama_pendamping AS nama_pendamping,
                          tpen.jabatan AS jabatan_pendamping
                      FROM
                          tb_penempatan_magang tppm
                      JOIN
                          tb_pendamping tpen ON tppm.id_pendamping = tpen.id_pendamping -- Join ke tabel pendamping dulu
                      JOIN
                          tb_permohonan_magang tpm ON tppm.id_permohonan = tpm.id_permohonan -- Lalu join ke permohonan magang
                      JOIN
                          tb_peserta tp ON tpm.id_peserta = tp.id_peserta -- Terakhir join ke peserta
                      ORDER BY
                          tppm.tanggal_mulai ASC, tp.nama ASC
                  "); ?>

          <?php while ($pecah = $ambil->fetch_assoc()) { ?>
            <tr>
              <td><?php echo $nomor; ?></td>
              <td><?php echo htmlspecialchars($pecah['nama_peserta']); ?></td>
              <td><?php echo htmlspecialchars($pecah['instansi']); ?></td>
              <td><?php echo tgl_indo($pecah['tanggal_mulai']) . ' s/d ' . tgl_indo($pecah['tanggal_selesai']); ?></td>
              <td><?php echo htmlspecialchars($pecah['status_magang']); ?></td>
              <td><?php echo htmlspecialchars($pecah['nama_pendamping']); ?></td>
              <td><?php echo htmlspecialchars($pecah['jabatan_pendamping']); ?></td>

            </tr>
            <?php $nomor++; ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>