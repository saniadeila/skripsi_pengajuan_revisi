<!DOCTYPE html>
<html lang="en">
<?php
session_start();
//koneksi ke database
include '../../koneksi.php';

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
<br><br>
<h4 style="margin-top: 30px;">
    <?php
    // Cek koneksi database
    if ($koneksi->connect_error) {
        die("Koneksi database gagal: " . $koneksi->connect_error);
    }

    // Inisialisasi variabel untuk bidang penempatan
    $id_bidang_from_post = '';
    $nama_bidang_terpilih = "SEMUA BIDANG"; // Nilai default jika tidak ada filter

    // Logika untuk mengambil nama bidang dari database berdasarkan ID yang dipost
    if (isset($_POST['id_bidang']) && !empty($_POST['id_bidang'])) {
        $id_bidang_from_post = $_POST['id_bidang'];

        // Siapkan query untuk mengambil nama bidang
        $query_get_nama_bidang = "SELECT nama_bidang FROM tb_bidang WHERE id_bidang = ?";

        // Gunakan prepared statement untuk keamanan
        if ($stmt = $koneksi->prepare($query_get_nama_bidang)) {
            // PERHATIKAN: SESUAIKAN 's' atau 'i' BERDASARKAN TIPE DATA id_bidang di database Anda
            // Jika INT, gunakan 'i'. Jika VARCHAR/TEXT, gunakan 's'.
            $param_type_bidang = "s"; // Asumsi string, ubah ke "i" jika integer
            $stmt->bind_param($param_type_bidang, $id_bidang_from_post);
            $stmt->execute();
            $stmt->bind_result($nama_bidang);
            $stmt->fetch();

            if ($nama_bidang) {
                $nama_bidang_terpilih = $nama_bidang;
            }
            $stmt->close();
        } else {
            error_log("Error preparing query to get bidang name: " . $koneksi->error);
        }
    }
    ?>

    <p align="center">DAFTAR PESERTA MAGANG
        <br>
        <span style="text-transform: uppercase; font-weight: bold;">
            <?php
            if ($nama_bidang_terpilih === "SEMUA BIDANG") {
                echo "SEMUA BIDANG PENEMPATAN";
            } else {
                echo "BIDANG PENEMPATAN: " . htmlspecialchars($nama_bidang_terpilih);
            }
            ?>
        </span>
    </p>
</h4>

<body>
    <table border="1" align="center" class="table1">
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