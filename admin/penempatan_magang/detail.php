<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Detail Data Penempatan Magang</h6>
    </div>

    <div class="card-body">

		<?php

		$ambil=$koneksi->query("SELECT * FROM tb_permohonan_magang, tb_penempatan_magang, tb_pendamping, tb_peserta, tb_bidang where tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_pendamping.id_pendamping = tb_penempatan_magang.id_pendamping AND tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_bidang.id_bidang = tb_permohonan_magang.id_bidang AND tb_penempatan_magang.id_penempatan ='$_GET[id]'");
		$pecah=$ambil->fetch_assoc();

		?>


<form method="post" enctype="multipart/form-data">
    <table class="table table-bordered">
        
        <?php 
        $status_peserta = $pecah['status_peserta'];
        if ($status_peserta == 'Siswa') { ?>
            <tr>
                <td><label for="nomor_kode">Nomor Induk:</label></td>
                <td><span><?php echo $pecah['nomor_kode']; ?></span></td>
            </tr>
        <?php } ?>

        <?php 
        if ($status_peserta == 'Mahasiswa') { ?>
            <tr>
                <td><label for="nomor_kode">NPM:</label></td>
                <td><span><?php echo $pecah['nomor_kode']; ?></span></td>
            </tr>
        <?php } ?>

        <tr>
            <td><label for="nama">Nama:</label></td>
            <td><span><?php echo $pecah['nama']; ?></span></td>
        </tr>

        <tr>
            <td><label for="telepon">Telepon:</label></td>
            <td><span><?php echo $pecah['telepon']; ?></span></td>
        </tr>

        <tr>
            <td><label for="prodi">Program Studi:</label></td>
            <td><span><?php echo $pecah['prodi']; ?></span></td>
        </tr>

        <tr>
            <td><label for="jurusan">Jurusan:</label></td>
            <td><span><?php echo $pecah['jurusan']; ?></span></td>
        </tr>

        <tr>
            <td><label for="nama_bidang">Bidang Magang:</label></td>
            <td><span><?php echo $pecah['nama_bidang']; ?></span></td>
        </tr>

        <tr>
            <td><label for="nama_pendamping">Nama Pendamping:</label></td>
            <td><span><?php echo $pecah['nama_pendamping']; ?></span></td>
        </tr>

        <tr>
            <td><label for="tanggal_mulai">Tanggal Mulai:</label></td>
            <td><span><?php echo tgl_indo($pecah['tanggal_mulai']); ?></span></td>
        </tr>

        <tr>
            <td><label for="tanggal_selesai">Tanggal Selesai:</label></td>
            <td><span><?php echo tgl_indo($pecah['tanggal_selesai']); ?></span></td>
        </tr>

        <tr>
            <td><label for="status_magang">Status Magang:</label></td>
            <td><span><?php echo $pecah['status_magang']; ?></span></td>
        </tr>

    </table>

    <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
</form>

	</div>
</div>

<?php
if (isset($_POST['ubah'])) 
{
	$koneksi->query("UPDATE tb_pendamping set nama='$_POST[nama]', fasilitas_pendamping='$_POST[fasilitas_pendamping]' WHERE id_pendamping='$_GET[id]'");
	echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=pendamping'>";
}
?>
