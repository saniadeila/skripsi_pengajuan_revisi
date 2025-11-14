<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
		<h6 class="m-0 font-weight-bold " style="color:black;">Edit Data Kegiatan Magang</h6>
	</div>

	<div class="card-body">

		<?php

		$ambil = $koneksi->query("SELECT * FROM tb_kegiatan_magang WHERE id_kegiatan='$_GET[id]'");
		$pecah = $ambil->fetch_assoc();

		?>


		<form method="post" enctype="multipart/form-data">

			<div class="form-group">
				<label>Tanggal Kegiatan</label>
				<input type="date" class="form-control" name="tanggal_kegiatan" value="<?php echo $pecah['tanggal_kegiatan']; ?>">
			</div>

			<div class="form-group">
				<label>Kegiatan (Isi dengan kegiatan yang dilakukan hari ini selama magang)</label>
				<textarea class="form-control" id="ckeditor" name="kegiatan" rows="5"><?php echo $pecah['kegiatan']; ?></textarea>
			</div>

			<button class="btn btn-primary" name="ubah">Simpan</button>

			<button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>

<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<?php
if (isset($_POST['ubah'])) {
	$koneksi->query("UPDATE tb_kegiatan_magang set tanggal_kegiatan='$_POST[tanggal_kegiatan]', kegiatan='$_POST[kegiatan]' WHERE id_kegiatan='$_GET[id]'");
	// echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";

	echo "<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil diperbarui.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=kegiatan_magang';
			}
		});
	</script>";
}
?>