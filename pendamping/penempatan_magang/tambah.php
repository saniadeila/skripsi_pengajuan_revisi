<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
		<h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Penempatan Magang</h6>
	</div>

	<div class="card-body">
		<form method="post" enctype="multipart/form-data">

			<div class="form-group">
				<label>Data Peserta Magang</label>
				<select class="form-control" name="id_permohonan" required>
					<option value="">--Data Peserta Magang--</option>
					<?php $ambil3 = $koneksi->query("SELECT * FROM tb_peserta, tb_permohonan_magang where tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_permohonan_magang.status = 'Diterima' AND tb_peserta.status_sekarang = ''");
					while ($setiap2 = $ambil3->fetch_assoc()) {
					?>
						<?php $hasil = $setiap2["id_peserta"] ?>

						<option value="<?php echo $setiap2["id_permohonan"] ?>">Nama Peserta: <?php echo $setiap2["nama"]; ?> - Jurusan: <?php echo $setiap2["jurusan"] ?></option>

					<?php } ?>

				</select>
			</div>

			<div class="form-group">
				<label>Data Pendamping</label>
				<select class="form-control" name="id_pendamping" required>
					<option value="">--Data Pendamping--</option>
					<?php $ambil4 = $koneksi->query("SELECT * FROM tb_pendamping");
					while ($setiap4 = $ambil4->fetch_assoc()) {
					?>
						<option value="<?php echo $setiap4["id_pendamping"] ?>">NIP: <?php echo $setiap4["nip"]; ?> - Nama: <?php echo $setiap4["nama_pendamping"] ?></option>
					<?php } ?>
				</select>
			</div>

			<div class="form-group">
				<label>Tanggal Mulai</label>
				<input type="date" class="form-control" name="tanggal_mulai" required>
			</div>

			<div class="form-group">
				<label>Tanggal Selesai</label>
				<input type="date" class="form-control" name="tanggal_selesai" required>
			</div>

			<button class="btn btn-primary" name="save">Simpan</button>

			<button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>
<script src="ckeditor/ckeditor.js"></script>
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<?php
if (isset($_POST['save'])) {
	// $koneksi->query("INSERT INTO tb_permohonan_magang ('id_peserta') VALUES('1')");
	$koneksi->query("INSERT INTO tb_penempatan_magang (id_permohonan, tanggal_mulai, tanggal_selesai, id_pendamping, status_magang) VALUES('$_POST[id_permohonan]','$_POST[tanggal_mulai]','$_POST[tanggal_selesai]','$_POST[id_pendamping]','Sedang Magang')");

	$koneksi->query("UPDATE tb_peserta set status_sekarang = 'Sedang Magang' WHERE id_peserta ='$hasil'");

	// echo "<div class='alert alert-info'>Data Tersimpan</div>";

	echo "<script>
	Swal.fire({
		icon: 'success',
		title: 'Berhasil!',
		text: 'Data berhasil disimpan.',
		confirmButtonText: 'OK'
	}).then((result) => {
		if (result.isConfirmed) {
			window.location.href = 'index.php?page=penempatan_magang';
		}
	});
</script>";
}
?>