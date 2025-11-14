<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Kegiatan Magang</h6>
    </div>

    <div class="card-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>Tanggal Kegiatan</label>
				<input type="date" class="form-control" name="tanggal_kegiatan" required>
			</div>

			<div class="form-group">
				<label>Kegiatan (Isi dengan kegiatan yang dilakukan hari ini selama magang)</label>
				<textarea class="form-control" id="ckeditor" name="kegiatan" rows="5"></textarea>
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
	// $koneksi->query("INSERT INTO tb_kegiatan_magang ('id_peserta') VALUES('1')");
	$koneksi->query("INSERT INTO tb_kegiatan_magang (tanggal_kegiatan, id_peserta, kegiatan) VALUES('$_POST[tanggal_kegiatan]','$_SESSION[id_peserta]','$_POST[kegiatan]')");

	// echo "<div class='alert alert-info'>Data Tersimpan</div>";

	echo "<script>alert('Data Tersimpan');</script>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=kegiatan_magang'>";
}
?>
