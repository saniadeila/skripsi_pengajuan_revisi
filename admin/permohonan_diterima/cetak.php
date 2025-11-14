<!DOCTYPE html>
<html lang="en">
<?php
session_start();
//koneksi ke database
include '../../koneksi.php';

?>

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

<?php
function tgl_indo($tanggal)
{
    $bulan = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
} ?>

<?php
function bulan($tanggal)
{
    $bulan = array(
        1 =>   'JANUARI',
        'FEBRUARI',
        'MARET',
        'APRIL',
        'MEI',
        'JUNI',
        'JULI',
        'AGUSTUS',
        'SEPTEMBER',
        'OKTOBER',
        'NOVEMBER',
        'DESEMBER'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $bulan[(int) $pecahkan[1]];
} ?>

<head>
    <script>
        window.print()
    </script>
    <meta charset="UTF-8">
    <script>
        window.print()
    </script>
    <link rel="stylesheet" type="text/css" href="style.css">

    <title>DPPKBPM Kota Banjarmasin</title>
    <link rel="shortcut icon" href="../../images/logo-bjm.png" />
    <style>
        .table1 {
            font-family: sans-serif;
            color: #444;
            border-collapse: collapse;
            width: 100%;
            border: 1px solid #000000;
        }

        .table1 tr th {
            background: #90EE90;
            color: #000000;
            font-weight: normal;
        }

        .table1,
        th,
        td {
            padding: 8px;
            text-align: center;
        }

        .table1 tr:hover {
            background-color: #E0FFFF;
        }

        .table1 tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<img src="../../images/kop.png" alt="" style="width :100%" />
<h4>
    <p align="center">LAPORAN REKAP PERMOHONAN MAGANG DITERIMA
        <br>
        <span style="text-transform: uppercase; font-weight: bold;">
            PERIODE BULAN <?= strtoupper($format_indonesia) ?>
        </span>
    </p>
</h4>

<body>
    <table border="1" align="center" class="table1">
        <tr>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Nomor Induk/NPM</th>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Program Studi</th>
                    <th>Jurusan</th>
                    <th>Bidang Penempatan</th>
                    <th>Status Permohonan</th>
                    <th>Keterangan</th>

                </tr>
            </thead>
            <tbody>
                <?php $nomor = 1; ?>
                <?php
                $bulan = $_POST['bulan']; // format: yyyy-mm
                $tahun = date('Y', strtotime($bulan));
                $bln   = date('m', strtotime($bulan));

                $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_bidang, tb_peserta where tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.status = 'Diterima' AND MONTH(tb_permohonan_magang.tanggal_permohonan) = '$bln' AND YEAR(tb_permohonan_magang.tanggal_permohonan) = '$tahun'"); ?>

                <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $nomor; ?></td>
                        <td><?php echo tgl_indo($pecah['tanggal_permohonan']); ?></td>
                        <td><?php echo $pecah['nomor_kode']; ?></td>
                        <td><?php echo $pecah['nama']; ?></td>
                        <td><?php echo $pecah['telepon']; ?></td>
                        <td><?php echo $pecah['prodi']; ?></td>
                        <td><?php echo $pecah['jurusan']; ?></td>
                        <td><?php echo $pecah['nama_bidang']; ?></td>
                        <td><?php echo $pecah['status']; ?></td>
                        <td><?php echo $pecah['keterangan']; ?></td>

                    </tr>
                    <?php $nomor++; ?>
                <?php } ?>
            </tbody>

    </table>
    <br><br>
    <table align="right" border="0">
        <tr>
            <td></td>
            <td style="font-size: 18px; text-align: left;">Banjarmasin, <?php echo tgl_indo(date('Y-m-d')); ?>
                <br>
                <?php
                $ambil2 = $koneksi->query("SELECT * FROM ttd LIMIT 1"); ?>

                <?php while ($pecah2 = $ambil2->fetch_assoc()) { ?>
                    Mengetahui, <?php echo $pecah2['jabatan']; ?>
                    <br>
                    <br>
                    <br>
                    <br>
                    <u><b><?php echo $pecah2['nama']; ?></b></u>
                    <br>
                    NIP. <?php echo $pecah2['nip']; ?>
                <?php } ?>
            </td>
        </tr>
    </table>
</body>

</html>