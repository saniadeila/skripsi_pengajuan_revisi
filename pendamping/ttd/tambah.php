<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Faskes</h6>
    </div>

    <div class="card-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>Kode Faskes</label>
				<input type="text" class="form-control" name="kd_faskes">
			</div>
			<div class="form-group">
				<label>Nama Faskes</label>
				<input type="text" class="form-control" name="nama">
			</div>
			<div class="form-group">
				<label>Telepon</label>
				<input type="text" class="form-control" name="telepon">
			</div>
			<div class="form-group">
				<label>Alamat</label>
				<input type="text" class="form-control" name="alamat">
			</div>
			<button class="btn btn-primary" name="save">Simpan</button>

			<button  onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>
<script src="ckeditor/ckeditor.js"></script>

<?php
if (isset($_POST['save'])) 
{
	$koneksi->query("INSERT INTO tb_faskes (kd_faskes, nama, telepon, alamat) VALUES('$_POST[kd_faskes]','$_POST[nama]','$_POST[telepon]','$_POST[alamat]')");
	// echo "<div class='alert alert-info'>Data Tersimpan</div>";
	echo "<script>alert('Data Tersimpan');</script>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=faskes'>";
}
?>
