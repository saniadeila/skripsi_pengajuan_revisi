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
<br><br>
<h4 style="margin-top: 30px;">
    <?php
    // Pastikan koneksi ke database sudah ada (misal: include '../koneksi.php';)
    // Jika tgl_indo() ada, pastikan juga sudah ter-include

    // Cek koneksi database (debugging)
    if ($koneksi->connect_error) {
        die("Koneksi database gagal: " . $koneksi->connect_error);
    }

    // Inisialisasi variabel
    $id_pendamping_from_post = ''; // Default empty
    $nama_pendamping_terpilih = "Tidak Ditemukan"; // Nilai default jika nama tidak ditemukan

    // DEBUG: Tampilkan data POST
    // echo '<pre>';
    // var_dump($_POST);
    // echo '</pre>';

    // Logika untuk mengambil nama pendamping dari database berdasarkan ID yang dipost
    if (isset($_POST['id_pendamping']) && !empty($_POST['id_pendamping'])) {
        $id_pendamping_from_post = $_POST['id_pendamping'];

        // Siapkan query untuk mengambil nama pendamping
        $query_get_nama = "SELECT nama_pendamping FROM tb_pendamping WHERE id_pendamping = ?";

        // Gunakan prepared statement untuk keamanan
        if ($stmt = $koneksi->prepare($query_get_nama)) {
            // PERHATIKAN: SESUAIKAN 's' atau 'i' BERDASARKAN TIPE DATA id_pendamping di database Anda
            // Jika INT, gunakan 'i'. Jika VARCHAR/TEXT, gunakan 's'.
            $param_type = "s"; // Asumsi string, ubah ke "i" jika integer
            $stmt->bind_param($param_type, $id_pendamping_from_post);
            $stmt->execute();
            $stmt->bind_result($nama_pendamping);
            $stmt->fetch();

            if ($nama_pendamping) {
                $nama_pendamping_terpilih = $nama_pendamping;
            } else {
                // DEBUG: Jika tidak ada hasil fetch
                // echo "DEBUG: Nama pendamping tidak ditemukan untuk ID: " . htmlspecialchars($id_pendamping_from_post) . "<br>";
            }
            $stmt->close();
        } else {
            // DEBUG: Jika prepared statement gagal
            echo "DEBUG: Error preparing query to get pendamping name: " . $koneksi->error . "<br>";
            error_log("Error preparing query to get pendamping name: " . $koneksi->error);
        }
    } else {
        // Jika tidak ada id_pendamping yang dipost, mungkin ini adalah tampilan awal
        $nama_pendamping_terpilih = "Pilih Pendamping"; // Atau pesan default lain
        // DEBUG: Jika $_POST['id_pendamping'] tidak diset atau kosong
        // echo "DEBUG: id_pendamping tidak diset atau kosong.<br>";
    }
    ?>

    <p align="center">DAFTAR PESERTA MAGANG BESERTA PENDAMPING
        <br>
        <span style="text-transform: uppercase; font-weight: bold;">
            NAMA PENDAMPING: <?php echo htmlspecialchars($nama_pendamping_terpilih); ?>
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

            </tr>
        </thead>
        <tbody>
            <?php $nomor = 1; ?>
            <?php
            $id = $_POST['id_pendamping'];
            $ambil = $koneksi->query("
                        SELECT
                            tp.nama AS nama_peserta,
                            tp.instansi,
                            tppm.tanggal_mulai,
                            tppm.tanggal_selesai,
                            tppm.status_magang,
                            tpen.nama_pendamping AS nama_pendamping,
                            tpen.jabatan AS jabatan_pendamping
                        FROM
                            tb_penempatan_magang tppm
                        JOIN
                            tb_pendamping tpen ON tppm.id_pendamping = tpen.id_pendamping
                        JOIN
                            tb_permohonan_magang tpm ON tppm.id_permohonan = tpm.id_permohonan
                        JOIN
                            tb_peserta tp ON tpm.id_peserta = tp.id_peserta
                        WHERE
                            tpen.id_pendamping = '$id' -- Tambahkan kondisi WHERE di sini
                        ORDER BY
                            tppm.tanggal_mulai ASC, tp.nama ASC;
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