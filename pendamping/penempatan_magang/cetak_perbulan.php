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
}?>


<?php
function betul($month) {
    // Convert month number to month name
    $months = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];
    
    return isset($months[$month]) ? $months[$month] : 'Bulan tidak valid';
}
?>

<head>
<script>window.print()</script>
    <meta charset="UTF-8">
    <script>window.print()</script>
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
 
.table1 tr th{
    background: #90EE90;
    color: 	#000000;
    font-weight: normal;
}
 
.table1, th, td {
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
<img src="../../images/kop.png" alt=""style="width :100%" />
<h4><p style="text-transform: uppercase;" align="center">LAPORAN REKAP PESERTA MAGANG 
    <br> BULAN <?PHP echo betul($_POST['bulan']) ?>
</p></h4>

<body>
<table border="1" align="center" class="table1">
    <tr>
        <thead>
          <tr>
            <th>No</th>
            <th>Nomor Induk/NPM</th>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Program Studi</th>
            <th>Jurusan</th>
            <th>Bidang</th>
            <th>Pendamping</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Status Magang</th>

          </tr>
        </thead>
        <tbody>
          <?php $nomor=1; ?>
          <?php 
         	$bulan = $_POST['bulan'];
         $ambil=$koneksi->query("SELECT * FROM tb_permohonan_magang, tb_penempatan_magang, tb_pendamping, tb_peserta, tb_bidang where tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_pendamping.id_pendamping = tb_penempatan_magang.id_pendamping AND tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_bidang.id_bidang = tb_permohonan_magang.id_bidang AND MONTH(tb_penempatan_magang.tanggal_mulai) = '$bulan'");?>

          <?php while($pecah = $ambil->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $nomor; ?></td>
            
            <td><?php echo $pecah['nomor_kode']; ?></td>
            <td><?php echo $pecah['nama']; ?></td>
            <td><?php echo $pecah['telepon']; ?></td>
            <td><?php echo $pecah['prodi']; ?></td>
            <td><?php echo $pecah['jurusan']; ?></td>
            <td><?php echo $pecah['nama_bidang']; ?></td>
            <td><?php echo $pecah['nama_pendamping']; ?></td>
            <td><?php echo tgl_indo($pecah['tanggal_mulai']); ?></td>
            <td><?php echo tgl_indo($pecah['tanggal_selesai']); ?></td>
            <td><?php echo $pecah['status_magang']; ?></td>
            
          </tr>
            <?php $nomor++; ?>
            <?php } ?>
        </tbody>
             
    </table>
     <br><br>
    <table align="right" border="0">
		<tr>
		    <td></td>
		    <td style="font-size: 18px; text-align: left;">Banjarmasin, <?php echo tgl_indo(date('Y-m-d'));?>
            <br>
            <?php 
          $ambil2=$koneksi->query("SELECT * FROM ttd LIMIT 1");?>

          <?php while($pecah2 = $ambil2->fetch_assoc()){ ?>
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
