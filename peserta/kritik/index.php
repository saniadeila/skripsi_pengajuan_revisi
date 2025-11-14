<a href="index.php?page=tambah_kritik" class="btn btn-primary">
  <i class="fas fa-plus"></i> Tambah Data Kritik dan Saran
</a>
<br><br>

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

            <?php
            $status_peserta = $_SESSION['status_peserta'];
            if ($status_peserta == 'Siswa') {
              echo "<th>Nomor Induk</th>";
            } elseif ($status_peserta == 'Mahasiswa') {
              echo "<th>NPM</th>";
            }
            ?>

            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jurusan</th>
            <th>Isi Kritik / Saran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $nomor = 1;
          $id_peserta = $_SESSION['id_peserta'];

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
                        WHERE 
                            tb_kritik.id_peserta = '$id_peserta'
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
              <td>
                <a href="index.php?page=detail_kritik&id=<?php echo $pecah['id_kritik'] ?>" class="btn btn-primary">
                  <i class="fas fa-eye"></i>
                </a>

                <?php if (empty($pecah['status']) || $pecah['status'] != 'Diterima') { ?>
                  <a href="index.php?page=ubah_kritik&id=<?php echo $pecah['id_kritik'] ?>" class="btn btn-warning">
                    <i class="fas fa-pen"></i>
                  </a>
                  <a href="index.php?page=hapus_kritik&id=<?php echo $pecah['id_kritik'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                    <i class="fas fa-trash"></i>
                  </a>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>