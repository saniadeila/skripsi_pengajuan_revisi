<!DOCTYPE html>
<html lang="en">
<?php
session_start();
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

<?php
$tgl1 = $_POST['tgl1'];
$tgl2 = $_POST['tgl2'];
?>

<body>
    <img src="../../images/kop.png" alt="" style="width: 100%" />
    <h4>
        <p align="center">LAPORAN DATA DAFTAR HADIR MAGANG
            <br>
            <span style="text-transform: uppercase; font-weight: bold;">
                MULAI TANGGAL <?php echo tgl_indo($tgl1) ?> S/D <?php echo tgl_indo($tgl2) ?>
            </span>
        </p>
    </h4>

    <table border="1" align="center" class="table1">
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
            <?php
            $nomor = 1;

            $tgl1 = $_POST['tgl1'];
            $tgl2 = $_POST['tgl2'];
            $id_peserta = $_SESSION['id_peserta'];

            $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_absensi, tb_bidang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_absensi.id_peserta = tb_peserta.id_peserta AND tb_absensi.id_peserta = '$id_peserta' AND tb_absensi.tanggal_absensi BETWEEN '$tgl1' AND '$tgl2' ORDER BY tb_absensi.tanggal_absensi ASC");

            while ($pecah = $ambil->fetch_assoc()) { ?>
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
                $ambil2 = $koneksi->query("SELECT tb_pendamping.nama_pendamping AS nama_pembimbing, tb_pendamping.nip AS nip_pembimbing FROM tb_permohonan_magang, tb_pendamping, tb_penempatan_magang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_penempatan_magang.id_pendamping = tb_pendamping.id_pendamping AND tb_peserta.id_peserta = '$id_peserta' LIMIT 1");
                while ($pecah2 = $ambil2->fetch_assoc()) { ?>
                    Mengetahui, Pembimbing Magang
                    <br><br><br><br>
                    <u><b><?php echo $pecah2['nama_pembimbing']; ?></b></u>
                    <br>
                    NIP. <?php echo $pecah2['nip_pembimbing']; ?>
                <?php } ?>
            </td>
        </tr>
    </table>

</body>

</html>