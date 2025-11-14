<!DOCTYPE html>
<html lang="en">
<?php
include '../../koneksi.php';

function tgl_indo($tanggal)
{
    $bulan = array(
        1 => 'Januari',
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
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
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

<head>
    <script>
        window.print()
    </script>
    <meta charset="UTF-8">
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

<body>
    <img src="../../images/kop.png" alt="" style="width: 100%" />
    <h4>
        <p align="center">LAPORAN DATA PENILAIAN MAGANG
            <br>
            <span style="text-transform: uppercase; font-weight: bold;">
                PERIODE BULAN <?= strtoupper($format_indonesia) ?>
            </span>
        </p>
    </h4>

    <table border="1" align="center" class="table1">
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
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;

            $bulan = $_POST['bulan']; // format: yyyy-mm
            $tahun = date('Y', strtotime($bulan));
            $bln   = date('m', strtotime($bulan));

            $ambil = $koneksi->query("SELECT *
                        FROM tb_nilai tn
                        JOIN tb_peserta tp ON tn.id_peserta = tp.id_peserta AND MONTH(tn.tanggal_nilai) = '$bln' AND YEAR(tn.tanggal_nilai) = '$tahun'");

            while ($pecah = $ambil->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $nomor; ?></td>
                    <td><?php echo tgl_indo($pecah['tanggal_nilai']); ?></td>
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

                </tr>
            <?php
                $nomor++;
            } ?>
        </tbody>
    </table>

    <br><br>
    <table align="right" border="0">
        <tr>
            <td></td>
            <td style="font-size: 18px; text-align: left;">
                Banjarmasin, <?php echo tgl_indo(date('Y-m-d')); ?>
                <br>
                <?php
                $ambil2 = $koneksi->query("SELECT * FROM ttd LIMIT 1");
                while ($pecah2 = $ambil2->fetch_assoc()) { ?>
                    Mengetahui, <?php echo $pecah2['jabatan']; ?>
                    <br><br><br><br>
                    <u><b><?php echo $pecah2['nama']; ?></b></u>
                    <br>
                    NIP. <?php echo $pecah2['nip']; ?>
                <?php } ?>
            </td>
        </tr>
    </table>

</body>

</html>