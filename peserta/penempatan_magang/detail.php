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
            <th scope="row">Nomor Induk:</th>
            <td><input type="text" class="form-control" name="nomor_kode" value="<?php echo $pecah['nomor_kode']; ?>" readonly style="background-color: white;"></td>
        </tr>
        <?php } ?>

        <?php 
            $status_peserta = $pecah['status_peserta'];
            if ($status_peserta == 'Mahasiswa') { ?>
        <tr>
            <th scope="row">NPM:</th>
            <td><input type="text" class="form-control" name="nomor_kode" value="<?php echo $pecah['nomor_kode']; ?>" readonly style="background-color: white;"></td>
        </tr>
        <?php } ?>

        <tr>
            <th scope="row">Nama:</th>
            <td><input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Telepon:</th>
            <td><input type="text" class="form-control" name="telepon" value="<?php echo $pecah['telepon']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Program Studi:</th>
            <td><input type="text" class="form-control" name="prodi" value="<?php echo $pecah['prodi']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Jurusan:</th>
            <td><input type="text" class="form-control" name="jurusan" value="<?php echo $pecah['jurusan']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Bidang Magang:</th>
            <td><input type="text" class="form-control" name="nama_bidang" value="<?php echo $pecah['nama_bidang']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Nama Pendamping:</th>
            <td><input type="text" class="form-control" name="nama_pendamping" value="<?php echo $pecah['nama_pendamping']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Tanggal Mulai:</th>
            <td><input type="text" class="form-control" name="tanggal_mulai" value="<?php echo tgl_indo($pecah['tanggal_mulai']); ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Tanggal Selesai:</th>
            <td><input type="text" class="form-control" name="tanggal_selesai" value="<?php echo tgl_indo($pecah['tanggal_selesai']); ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Status Magang:</th>
            <td><input type="text" class="form-control" name="status_magang" value="<?php echo $pecah['status_magang']; ?>" readonly style="background-color: white;"></td>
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
