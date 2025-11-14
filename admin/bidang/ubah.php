<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Edit Data Bidang</title>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

	<div class="card shadow mb-4">
		<div class="card-header py-3" style="background-color: #ff8f8f;">
			<h6 class="m-0 font-weight-bold" style="color:black;">Edit Data Bidang</h6>
		</div>

		<div class="card-body">
			<?php
			$ambil = $koneksi->query("SELECT * FROM tb_bidang WHERE id_bidang='$_GET[id]'");
			$pecah = $ambil->fetch_assoc();
			?>

			<form method="post" enctype="multipart/form-data">
				<div class="form-group">
					<label>Kode Bidang</label>
					<input type="text" class="form-control" name="kd_bidang" value="<?php echo $pecah['kd_bidang']; ?>" style="background-color: white;">
				</div>

				<div class="form-group">
					<label>Nama Bidang</label>
					<input type="text" class="form-control" name="nama_bidang" value="<?php echo $pecah['nama_bidang']; ?>" style="background-color: white;">
				</div>

				<div class="form-group">
					<label>Kepala Bidang</label>
					<input type="text" class="form-control" name="kabid" value="<?php echo $pecah['kabid']; ?>" style="background-color: white;">
				</div>

				<div class="form-group">
					<label>Kuota Magang</label>
					<input type="number" class="form-control" name="kuota" value="<?php echo $pecah['kuota']; ?>" style="background-color: white;">
				</div>

				<div class="form-group">
					<label for="kualifikasi">Kualifikasi</label>
					<textarea class="form-control" name="kualifikasi" id="kualifikasi" rows="4" style="background-color: white;" required><?php echo $pecah['kualifikasi']; ?></textarea>
				</div>


				<button class="btn btn-primary" name="ubah">Simpan</button>
				<button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
			</form>
		</div>
	</div>

	<?php
	if (isset($_POST['ubah'])) {
		$koneksi->query("UPDATE tb_bidang SET 
		kd_bidang='$_POST[kd_bidang]', 
		nama_bidang='$_POST[nama_bidang]', 
		kabid='$_POST[kabid]',
		kuota='$_POST[kuota]',
		kualifikasi='$_POST[kualifikasi]'
		WHERE id_bidang='$_GET[id]'");

		echo "
	<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil diperbaharui.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=bidang';
			}
		});
	</script>";
	}
	?>

</body>

</html>