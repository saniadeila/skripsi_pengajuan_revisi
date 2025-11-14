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

<form action="absensi/cetak.php" method="post" target="_blank">
    <div class="input-group ">
        <button type="button" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>

        <input type="hidden" class="col-md-2" readonly name="bulan" value="<?PHP echo $_POST['bulan'] ?>">
        <input type="text" class="col-md-2" readonly value="<?= $format_indonesia ?>">
        <span>
            &nbsp;<button type="submit" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="mdi mdi-24px mdi-printer"></i>Cetak</button>
            &nbsp;

        </span>

        <div style=" font-weight: bold; background-color: red; color: #fff;" class="btn">
            <a href="index.php?page=laporan_absensi_magang" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
                Kembali
            </a>
        </div>
    </div>
</form>
<br>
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
                        <th>Status Absensi</th>
                        <th>Keterangan</th>

                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = 1; ?>
                    <?php
                    $bulan = $_POST['bulan']; // format: yyyy-mm
                    $tahun = date('Y', strtotime($bulan));
                    $bln   = date('m', strtotime($bulan));

                    $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_absensi, tb_bidang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_absensi.id_peserta = tb_peserta.id_peserta AND MONTH(tb_absensi.tanggal_absensi) = '$bln' AND YEAR(tb_absensi.tanggal_absensi) = '$tahun' ORDER BY tb_absensi.tanggal_absensi ASC"); ?>

                    <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $nomor; ?></td>
                            <td><?php echo tgl_indo($pecah['tanggal_absensi']); ?></td>
                            <td><?php echo $pecah['nomor_kode']; ?></td>
                            <td><?php echo $pecah['nama']; ?></td>
                            <td><?php echo $pecah['prodi']; ?></td>
                            <td><?php echo $pecah['jurusan']; ?></td>
                            <td><?php echo $pecah['nama_bidang']; ?></td>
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

                        </tr>
                        <?php $nomor++; ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>