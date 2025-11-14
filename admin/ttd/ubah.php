<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Setting Tanda Tangan</h6>
    </div>

    <div class="card-body">

		<?php

		$ambil=$koneksi->query("SELECT * FROM ttd WHERE id_ttd='$_GET[id]'");
		$pecah=$ambil->fetch_assoc();

		?>


		<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>NIP</label>
				<input type="text" class="form-control" name="nip" value="<?php echo $pecah['nip']; ?>" style="background-color: white;">
			</div>

			<div class="form-group">
				<label>Nama</label>
				<input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>" style="background-color: white;">
			</div>

			<div class="form-group">
				<label>Jabatan</label>
				<input type="text" class="form-control" name="jabatan" value="<?php echo $pecah['jabatan']; ?>" style="background-color: white;">
			</div>

			<button class="btn btn-primary" name="ubah">Simpan</button>

			<button  onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>

<?php
if (isset($_POST['ubah'])) 
{
	$koneksi->query("UPDATE ttd set nip='$_POST[nip]',nama='$_POST[nama]', jabatan='$_POST[jabatan]' WHERE id_ttd='$_GET[id]'");
	// echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
	echo "<script>alert('Data Berhasil Diubah');</script>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=ttd'>";
}
?>
