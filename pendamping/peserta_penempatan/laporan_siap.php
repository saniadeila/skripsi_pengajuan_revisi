<?php
// Pastikan koneksi ke database sudah ada (misal: include '../koneksi.php';)
// Jika tgl_indo() ada, pastikan juga sudah ter-include

// Cek koneksi database (debugging)
if ($koneksi->connect_error) {
  die("Koneksi database gagal: " . $koneksi->connect_error);
}

// Inisialisasi variabel
$id_bidang_from_post = ''; // Default empty
$nama_bidang_terpilih = "Tidak Ditemukan"; // Nilai default jika nama tidak ditemukan

// DEBUG: Tampilkan data POST
// echo '<pre>';
// var_dump($_POST);
// echo '</pre>';

// Logika untuk mengambil nama bidang dari database berdasarkan ID yang dipost
if (isset($_POST['id_bidang']) && !empty($_POST['id_bidang'])) {
  $id_bidang_from_post = $_POST['id_bidang'];

  // Siapkan query untuk mengambil nama bidang
  $query_get_nama = "SELECT nama_bidang FROM tb_bidang WHERE id_bidang = ?";

  // Gunakan prepared statement untuk keamanan
  if ($stmt = $koneksi->prepare($query_get_nama)) {
    // PERHATIKAN: SESUAIKAN 's' atau 'i' BERDASARKAN TIPE DATA id_bidang di database Anda
    // Jika INT, gunakan 'i'. Jika VARCHAR/TEXT, gunakan 's'.
    $param_type = "s"; // Asumsi string, ubah ke "i" jika integer
    $stmt->bind_param($param_type, $id_bidang_from_post);
    $stmt->execute();
    $stmt->bind_result($nama_bidang);
    $stmt->fetch();

    if ($nama_bidang) {
      $nama_bidang_terpilih = $nama_bidang;
    } else {
      // DEBUG: Jika tidak ada hasil fetch
      // echo "DEBUG: Nama bidang tidak ditemukan untuk ID: " . htmlspecialchars($id_bidang_from_post) . "<br>";
    }
    $stmt->close();
  } else {
    // DEBUG: Jika prepared statement gagal
    echo "DEBUG: Error preparing query to get bidang name: " . $koneksi->error . "<br>";
    error_log("Error preparing query to get bidang name: " . $koneksi->error);
  }
} else {
  // Jika tidak ada id_bidang yang dipost, mungkin ini adalah tampilan awal
  $nama_bidang_terpilih = "Pilih bidang"; // Atau pesan default lain
  // DEBUG: Jika $_POST['id_bidang'] tidak diset atau kosong
  // echo "DEBUG: id_bidang tidak diset atau kosong.<br>";
}
?>

<div class="row mb-3 align-items-center">
  <div class="col-md-8 col-lg-9">
    <form target="_blank" action="peserta_penempatan/cetak.php" method="post" class="d-flex align-items-center gap-2">
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text" style="font-weight: bold; background-color:#1685a9; color: #fff;">Bidang Penempatan</span>
        </div>
        <input type="hidden" name="id_bidang" value="<?php echo htmlspecialchars($id_bidang_from_post); ?>">
        <input type="text" class="form-control" value="<?php echo htmlspecialchars($nama_bidang_terpilih); ?>" readonly>
        <div class="input-group-append">
          <button type="submit" class="btn" style="font-weight: bold; background-color:#1685a9; color: #fff;"><i class="fas fa-print"></i> Cetak Laporan</button>
        </div>
      </div>
    </form>
  </div>

  <div class="col-md-4 col-lg-3 text-md-end mt-2 mt-md-0">
    <a href="index.php?page=laporan_peserta_penempatan" class="btn btn-danger" style="font-weight: bold;">
      Kembali
    </a>
  </div>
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
          $id = $_POST['id_bidang'];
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
                    WHERE
                          tbid.id_bidang = '$id' -- Tambahkan kondisi WHERE di sini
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
            <?php $nomor++; ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>