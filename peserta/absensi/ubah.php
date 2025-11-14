<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
		<h6 class="m-0 font-weight-bold " style="color:black;">Edit Data Absensi Magang</h6>
	</div>

	<div class="card-body">

		<?php

		$ambil = $koneksi->query("SELECT * FROM tb_absensi WHERE id_absensi='$_GET[id]'");
		$pecah = $ambil->fetch_assoc();

		?>


		<form method="post" enctype="multipart/form-data">

			<div class="form-group">
				<label>Tanggal Absensi</label>
				<input type="date" class="form-control" name="tanggal_absensi" value="<?php echo $pecah['tanggal_absensi']; ?>">
			</div>

			<div class="form-group">
				<label>Status Absensi</label>
				<select class="form-control" name="absensi" id="absensi" required>
					<option value="Hadir" <?php if ($pecah['absensi'] == 'Hadir') { ?> selected="selected" <?php } ?>>Hadir</option>
					<option value="Izin" <?php if ($pecah['absensi'] == 'Izin') { ?> selected="selected" <?php } ?>>Izin</option>
					<option value="Tanpa Keterangan" <?php if ($pecah['absensi'] == 'Tanpa Keterangan') { ?> selected="selected" <?php } ?>>Tanpa Keterangan</option>
				</select>
			</div>

			<div class="form-group">
				<label>Keterangan (Isi jika status absensi Izin)</label>
				<textarea class="form-control" id="ckeditor" name="keterangan" rows="5"><?php echo $pecah['keterangan']; ?></textarea>
			</div>

			<button class="btn btn-primary" name="ubah">Simpan</button>

			<button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>

<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<?php
if (isset($_POST['ubah'])) {
	$koneksi->query("UPDATE tb_absensi set tanggal_absensi='$_POST[tanggal_absensi]', absensi='$_POST[absensi]', keterangan='$_POST[keterangan]' WHERE id_absensi='$_GET[id]'");
	// echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";

	echo "<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil Diperbarui.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=absensi';
			}
		});
	</script>";
}
?>