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

<form action="kegiatan_magang/cetak.php" method="post" target="_blank">
    <div class="input-group ">
        <button type="button" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>

        <input type="hidden" class="col-md-2" readonly name="bulan" value="<?PHP echo $_POST['bulan'] ?>">
        <input type="text" class="col-md-2" readonly value="<?= $format_indonesia ?>">
        <span>
            &nbsp;<button type="submit" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="mdi mdi-24px mdi-printer"></i>Cetak</button>
            &nbsp;

        </span>

        <div style=" font-weight: bold; background-color: red; color: #fff;" class="btn">
            <a href="index.php?page=laporan_kegiatan_magang" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
                Kembali
            </a>
        </div>
    </div>
</form>
<br><br>
<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Data Daftar Kegiatan Magang</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Kegiatan</th>
                        <th>Nomor Induk/NPM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Jurusan</th>
                        <th>Bidang</th>
                        <th>Kegiatan</th>
                        <th>Bukti Kegiatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = 1; ?>
                    <?php
                    $bulan = $_POST['bulan']; // format: yyyy-mm
                    $tahun = date('Y', strtotime($bulan));
                    $bln   = date('m', strtotime($bulan));

                    $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_kegiatan_magang, tb_bidang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_kegiatan_magang.id_peserta = tb_peserta.id_peserta AND MONTH(tb_kegiatan_magang.tanggal_kegiatan) = '$bln' AND YEAR(tb_kegiatan_magang.tanggal_kegiatan) = '$tahun' ORDER BY tb_kegiatan_magang.tanggal_kegiatan ASC"); ?>

                    <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $nomor; ?></td>
                            <td><?php echo tgl_indo($pecah['tanggal_kegiatan']); ?></td>
                            <td><?php echo $pecah['nomor_kode']; ?></td>
                            <td><?php echo $pecah['nama']; ?></td>
                            <td><?php echo $pecah['prodi']; ?></td>
                            <td><?php echo $pecah['jurusan']; ?></td>
                            <td><?php echo $pecah['nama_bidang']; ?></td>
                            <td><?php echo $pecah['kegiatan']; ?></td>
                            <td>
                                <?php if (!empty($pecah['bukti'])): ?>
                                    <a href="javascript:void(0);"
                                        class="btn btn-primary btn-sm"
                                        onclick="showBukti('../bukti/<?php echo $pecah['bukti']; ?>')">
                                        Lihat Bukti
                                    </a>
                                <?php else: ?>
                                    <span class="text-danger">Bukti tidak tersedia</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php $nomor++; ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Modal Popup -->
<div id="buktiModal" style="display:none; position:fixed; top:10%; left:50%; transform:translateX(-50%);
                             background:#fff; padding:20px; box-shadow:0px 0px 10px rgba(0,0,0,0.5); z-index:1000;">
    <span onclick="closeModal()" style="cursor:pointer; float:right; font-size:20px;">&times;</span>
    <img id="buktiImage" src="" alt="Bukti Kegiatan" style="max-width:100%; height:auto;">
</div>

<!-- Overlay Latar Belakang -->
<div id="buktiOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
                             background-color:rgba(0, 0, 0, 0.5); z-index:999;"></div>


<script>
    function showBukti(imagePath) {
        document.getElementById("buktiOverlay").style.display = "block";
        document.getElementById("buktiModal").style.display = "block";
        document.getElementById("buktiImage").src = imagePath;
    }

    function closeModal() {
        document.getElementById("buktiOverlay").style.display = "none";
        document.getElementById("buktiModal").style.display = "none";
        document.getElementById("buktiImage").src = "";
    }
</script>