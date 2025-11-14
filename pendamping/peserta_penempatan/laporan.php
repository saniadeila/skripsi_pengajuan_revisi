<div style="display: flex; align-items: center; justify-content: flex-start; gap: 10px; margin-bottom: 15px;">


  <form action="index.php?page=laporan_peserta_penempatan_siap" method="post">
    <div class="input-group">
      <button type="button" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bidang Penempatan</button>
      <select name="id_bidang" id="nama_bidang_select" class="form-control" style="border-radius: 0;" required>
        <option value="">-- Pilih --</option>
        <?php
        // Query untuk mengambil data pendamping dari tb_pendamping
        $query_bidang = "SELECT id_bidang, nama_bidang FROM tb_bidang ORDER BY nama_bidang ASC";
        $result_bidang = $koneksi->query($query_bidang);

        // Periksa jika query berhasil dieksekusi
        if ($result_bidang) {
          // Loop untuk menampilkan setiap pendamping sebagai opsi
          while ($data_pendamping = $result_bidang->fetch_assoc()) {
        ?>
            <option value="<?php echo htmlspecialchars($data_pendamping['id_bidang']); ?>">
              <?php echo htmlspecialchars($data_pendamping['id_bidang']); ?> - <?php echo htmlspecialchars($data_pendamping['nama_bidang']); ?>
            </option>
        <?php
          }
          // Bebaskan hasil query
          $result_bidang->free();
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

  <a target="_blank" href="peserta_penempatan/cetak_semua.php" class="btn" style="font-weight: bold; background-color:#1685a9; color: #fff;">
    <i class="fas fa-print"></i> Cetak Semua Data
  </a>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3" style="background-color: #ff8f8f;">
    <h6 class="m-0 font-weight-bold" style="color:black;">Data Peserta Magang</h6>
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
            <th>Bidang Penempatan</th>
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
                            tpen.jabatan AS jabatan_pendamping,
                            tbid.nama_bidang AS bidang_penempatan -- Mengambil nama_bidang dari tb_bidang
                        FROM
                            tb_penempatan_magang tppm
                        JOIN
                            tb_pendamping tpen ON tppm.id_pendamping = tpen.id_pendamping
                        JOIN
                            tb_permohonan_magang tpm ON tppm.id_permohonan = tpm.id_permohonan
                        JOIN
                            tb_peserta tp ON tpm.id_peserta = tp.id_peserta
                        JOIN
                            tb_bidang tbid ON tpm.id_bidang = tbid.id_bidang -- JOIN ke tb_bidang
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
              <td><?php echo htmlspecialchars($pecah['bidang_penempatan']); ?></td>
            </tr>
          <?php $nomor++;
          } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>