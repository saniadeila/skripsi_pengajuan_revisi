<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Detail Data Faskes</h6>
    </div>

    <div class="card-body">

		<?php

		$ambil=$koneksi->query("SELECT * FROM tb_faskes WHERE id_faskes='$_GET[id]'");
		$pecah=$ambil->fetch_assoc();

		?>


		<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>Kode Faskes</label>
				<input type="text" class="form-control" name="kd_faskes" value="<?php echo $pecah['kd_faskes']; ?>" readonly style="background-color: white;">
			</div>

			<div class="form-group">
				<label>Nama Faskes</label>
				<input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>" readonly style="background-color: white;">
			</div>

			<div class="form-group">
				<label>Telepon</label>
				<input type="text" class="form-control" name="telepon" value="<?php echo $pecah['telepon']; ?>" readonly style="background-color: white;">
			</div>

			<div class="form-group">
				<label>Alamat</label>
				<input type="text" class="form-control" name="alamat" value="<?php echo $pecah['alamat']; ?>" readonly style="background-color: white;">
			</div>

			<button  onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>

<?php
if (isset($_POST['ubah'])) 
{
	$koneksi->query("UPDATE tb_faskes set nama='$_POST[nama]', fasilitas_faskes='$_POST[fasilitas_faskes]' WHERE id_faskes='$_GET[id]'");
	echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=faskes'>";
}
?>
