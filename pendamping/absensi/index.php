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
            <th>Nomor Induk/NPM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jurusan</th>
            <th>Bidang</th>
            <th>Nama Pendamping</th>
            <th>Status Absensi</th>
            <th>Keterangan</th>

            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $nomor = 1; ?>
          <?php
          $id_pendamping_login = $_SESSION['id_pendamping'];
          $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_pendamping, tb_absensi, tb_bidang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_absensi.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_pendamping.id_bidang AND tb_pendamping.id_pendamping = '$id_pendamping_login' ORDER BY tb_absensi.tanggal_absensi ASC"); ?>

          <?php while ($pecah = $ambil->fetch_assoc()) { ?>
            <tr>
              <td><?php echo $nomor; ?></td>
              <td><?php echo tgl_indo($pecah['tanggal_absensi']); ?></td>
              <td><?php echo $pecah['nomor_kode']; ?></td>
              <td><?php echo $pecah['nama']; ?></td>
              <td><?php echo $pecah['prodi']; ?></td>
              <td><?php echo $pecah['jurusan']; ?></td>
              <td><?php echo $pecah['nama_bidang']; ?></td>
              <td><?php echo $pecah['nama_pendamping']; ?></td>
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

                <a href="index.php?page=hapus_absensi&id=<?php echo $pecah['id_absensi'] ?>" class="btn-danger btn"><i class="fas fa-trash"></i></a>

              </td>
            </tr>
            <?php $nomor++; ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>