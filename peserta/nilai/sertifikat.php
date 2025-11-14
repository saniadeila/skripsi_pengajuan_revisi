<?php
session_start();
include '../../koneksi.php';

// Fungsi untuk mengubah format tanggal ke format Indonesia
function tgl_indo($tanggal)
{
    $bulan = [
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
    ];
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}

// Ambil data berdasarkan id_nilai dari parameter GET, pastikan semua kolom nilai diambil
$ambil = $koneksi->query("
    SELECT tn.*, tp.*, tpm.*, tppm.*, tpd.*, tb.*
    FROM tb_nilai tn
    JOIN tb_peserta tp ON tn.id_peserta = tp.id_peserta
    JOIN tb_permohonan_magang tpm ON tp.id_peserta = tpm.id_peserta
    JOIN tb_penempatan_magang tppm ON tpm.id_permohonan = tppm.id_permohonan
    JOIN tb_pendamping tpd ON tppm.id_pendamping = tpd.id_pendamping
    JOIN tb_bidang tb ON tpm.id_bidang = tb.id_bidang
    WHERE tn.id_nilai = '$_GET[id]'");

$pecah = $ambil->fetch_assoc();

// Menghitung nilai total (rata-rata) dari 10 kriteria
$nilai_total = 0;
$nilai_total += $pecah['sikap_sopansantun'];
$nilai_total += $pecah['kedisiplinan'];
$nilai_total += $pecah['kesungguhan'];
$nilai_total += $pecah['kemampuan_bekerja_sendiri'];
$nilai_total += $pecah['kemampuan_bekerja_sama'];
$nilai_total += $pecah['ketelitian'];
$nilai_total += $pecah['kemampuan_mengemukakan_pendapat'];
$nilai_total += $pecah['kemampuan_menyerap_hal_baru'];
$nilai_total += $pecah['inisiatif_kreativitas'];
$nilai_total += $pecah['kepuasan_pemberi_kerja'];
$nilai_rata_rata = round($nilai_total / 10, 2);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sertifikat Magang</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #eee;
            margin: 0;
            padding: 20px;
        }

        #pdfContent {
            /* Container utama untuk seluruh konten yang akan di-scroll dan diunduh */
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .modal-content, .page-two-content {
            /* Gaya umum untuk kedua halaman */
            background: #fff;
            padding: 60px 40px;
            border: 5px solid #ccc;
            border-radius: 15px;
            width: 90%;
            max-width: 1000px;
            box-shadow: 0px 0px 30px rgba(0, 0, 0, 0.5);
            color: #000;
            text-align: center;
            margin: 20px 0; /* Memberikan jarak antar halaman */
        }

        .modal-content {
            background: url('polos.jpg') no-repeat center center;
            background-size: cover;
        }

        .page-break {
            /* html2pdf.js akan mengenali kelas ini dan membuat halaman baru */
            page-break-before: always;
        }

        .page-two-content {
            text-align: left;
        }
        
        .header {
            text-align: center;
        }

        .header-top {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .header-top img {
            width: 100px;
        }

        .header-top h2 {
            font-size: 20px;
            margin: 0;
            line-height: 1.4;
            text-transform: uppercase;
        }

        .judul-sertifikat {
            margin: 20px 0 5px;
            font-size: 36px;
            font-family: 'Brush Script MT', cursive;
            color: #2c2c2c;
        }

        .subjudul {
            font-size: 20px;
            margin-bottom: 30px;
        }

        .recipient {
            font-size: 32px;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
            display: inline-block;
            padding: 5px 20px;
        }

        .bawah {
            font-size: 22px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 30px;
        }

        .info {
            font-size: 24px;
            margin-bottom: 30px;
        }

        .ttd {
            text-align: right;
            margin-top: 50px;
        }

        .nama-ttd {
            display: inline-block;
            text-align: center;
            margin-top: 80px;
            line-height: 1.5;
            font-weight: bold;
        }

        .nama-ttd span {
            text-decoration: underline;
        }

        .btn-download {
            display: block;
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #444;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            z-index: 1000;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
        }
        
        /* Gaya untuk tabel rincian nilai */
        .page-two-content table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .page-two-content th,
        .page-two-content td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .page-two-content th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <button class="no-print btn-download" onclick="downloadPDF()">Download PDF</button>

    <div id="pdfContent">
        <!-- Halaman 1: Sertifikat Utama -->
        <div class="modal-content" id="halaman1">
            <div class="header">
                <div class="header-top">
                    <img src="../../images/logo-bjm.png" alt="Logo DPPKBPM">
                    <h2>
                        DINAS PENGENDALIAN PENDUDUK, KELUARGA BERENCANA <br>
                        DAN PEMBERDAYAAN MASYARAKAT KOTA BANJARMASIN
                    </h2>
                </div>
                <h1 class="judul-sertifikat">SERTIFIKAT</h1>
                <div class="subjudul">Diberikan Kepada:</div>
            </div>

            <div class="recipient"><?php echo $pecah['nama']; ?></div> <br>
            <div class="bawah"><?php echo $pecah['instansi']; ?></div>

            <div class="info">
                Telah Menyelesaikan Magang Mulai Dari<br>
                <strong><?php echo tgl_indo($pecah['tanggal_mulai']); ?></strong>
                s/d
                <strong><?php echo tgl_indo($pecah['tanggal_selesai']); ?></strong>
            </div>

            <?php
            $ambil2 = $koneksi->query("SELECT * FROM ttd LIMIT 1"); ?>
            <?php while ($pecah2 = $ambil2->fetch_assoc()) { ?>
                <div class="ttd">
                    <div>Banjarmasin, <?php echo tgl_indo(date('Y-m-d')); ?></div>
                    <div class="nama-ttd">
                        <span style="text-decoration: underline;"><?php echo $pecah2['nama']; ?></span><br>
                        <?php echo $pecah2['nip']; ?>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- Halaman 2: Rincian Nilai -->
        <div class="page-two-content page-break" id="halaman2">
            <h2 style="text-align: center; margin-bottom: 20px;">Rincian Penilaian Magang</h2>
            <h3 style="text-align: center; margin-bottom: 30px;">
                Peserta: <?php echo $pecah['nama']; ?>
            </h3>

            <table>
                <thead>
                    <tr>
                        <th>Kriteria Penilaian</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Sikap & Sopan Santun</td><td><?php echo $pecah['sikap_sopansantun']; ?></td></tr>
                    <tr><td>Kedisiplinan</td><td><?php echo $pecah['kedisiplinan']; ?></td></tr>
                    <tr><td>Kesungguhan</td><td><?php echo $pecah['kesungguhan']; ?></td></tr>
                    <tr><td>Kemampuan Bekerja Sendiri</td><td><?php echo $pecah['kemampuan_bekerja_sendiri']; ?></td></tr>
                    <tr><td>Kemampuan Bekerja Sama</td><td><?php echo $pecah['kemampuan_bekerja_sama']; ?></td></tr>
                    <tr><td>Ketelitian</td><td><?php echo $pecah['ketelitian']; ?></td></tr>
                    <tr><td>Kemampuan Mengemukakan Pendapat</td><td><?php echo $pecah['kemampuan_mengemukakan_pendapat']; ?></td></tr>
                    <tr><td>Kemampuan Menyerap Hal Baru</td><td><?php echo $pecah['kemampuan_menyerap_hal_baru']; ?></td></tr>
                    <tr><td>Inisiatif & Kreativitas</td><td><?php echo $pecah['inisiatif_kreativitas']; ?></td></tr>
                    <tr><td>Kepuasan Pemberi Kerja</td><td><?php echo $pecah['kepuasan_pemberi_kerja']; ?></td></tr>
                </tbody>
            </table>
            
            <p style="margin-top: 20px;"><strong>Nilai Total (Rata-rata):</strong> <?php echo $nilai_rata_rata; ?></p>
        </div>
    </div>
    
    <script>
        function downloadPDF() {
            const button = document.querySelector('.btn-download');
            button.style.display = 'none';

            const element = document.getElementById('pdfContent');

            html2pdf(element, {
                margin: 0,
                filename: 'sertifikat-magang-detail.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
            }).save().finally(() => {
                // Tampilkan kembali tombol setelah proses selesai
                button.style.display = 'block';
            });
        }
    </script>
</body>
</html>
