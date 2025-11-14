<?php
// Ambil data dari POST
$bulan_input = $_POST['bulan']; // Format: 2025-06
$tanggal     = strtotime($bulan_input);

// Array bulan Indonesia
$bulan_indonesia = [
  '01' => 'Januari',
  '02' => 'Februari',
  '03' => 'Maret',
  '04' => 'April',
  '05' => 'Mei',
  '06' => 'Juni',
  '07' => 'Juli',
  '08' => 'Agustus',
  '09' => 'September',
  '10' => 'Oktober',
  '11' => 'November',
  '12' => 'Desember'
];

// Pisahkan bulan dan tahun
$bulan = date('m', $tanggal);
$tahun = date('Y', $tanggal);
$nama_bulan = $bulan_indonesia[$bulan];

// Hasil akhir
$format_indonesia = $nama_bulan . ' ' . $tahun;
?>

<form action="kritik/cetak.php" method="post" target="_blank">
  <div class="input-group ">
    <button type="button" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>

    <input type="hidden" class="col-md-2" readonly name="bulan" value="<?PHP echo $_POST['bulan'] ?>">
    <input type="text" class="col-md-2" readonly value="<?= $format_indonesia ?>">
    <span>
      &nbsp;<button type="submit" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="mdi mdi-24px mdi-printer"></i>Cetak</button>
      &nbsp;

    </span>

    <div style=" font-weight: bold; background-color: red; color: #fff;" class="btn">
      <a href="index.php?page=laporan_kritik_saran" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
        Kembali
      </a>
    </div>
  </div>
</form>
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

          // Ambil data bulan dari form
          $bulan = $_POST['bulan']; // Format: yyyy-mm
          $tahun = date('Y', strtotime($bulan));
          $bln   = date('m', strtotime($bulan));

          // Query data kritik sesuai bulan dan tahun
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
                      MONTH(tb_kritik.tanggal_kritik) = '$bln' 
                      AND YEAR(tb_kritik.tanggal_kritik) = '$tahun'
                  ";

          // Eksekusi query
          $ambil = $koneksi->query($query) or die("Query error: " . $koneksi->error);

          // Loop hasil query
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