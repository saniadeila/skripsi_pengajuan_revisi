<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
		<h6 class="m-0 font-weight-bold " style="color:black;">Edit Status Magang</h6>
	</div>

	<div class="card-body">

		<?php

		$ambil = $koneksi->query("SELECT * FROM tb_penempatan_magang WHERE id_penempatan='$_GET[id]'");
		$pecah = $ambil->fetch_assoc();

		?>


		<form method="post" enctype="multipart/form-data">


			<div class="form-group">
				<label>Status Magang</label>
				<select class="form-control" name="status_magang" id="status_magang" required>
					<option value="Sedang Magang" <?php if ($pecah['status_magang'] == 'Sedang Magang') { ?> selected="selected" <?php } ?>>Sedang Magang</option>
					<option value="Magang Selesai" <?php if ($pecah['status_magang'] == 'Magang Selesai') { ?> selected="selected" <?php } ?>>Magang Selesai</option>
				</select>
			</div>

			<div class="form-group" style="display: none;">
				<label>ID</label>
				<select class="form-control" name="id_permohonan">
					<option value="">--ID--</option>
					<?php
					$data_bidang = array();

					$ambil2 = $koneksi->query("SELECT * FROM tb_peserta, tb_permohonan_magang where tb_peserta.id_peserta = tb_permohonan_magang.id_peserta");
					while ($tiap2 = $ambil2->fetch_assoc()) {
						$data_bidang[] = $tiap2;
					}
					?>
					<?php foreach ($data_bidang as $key => $value): ?>

						<?php $hasil = $value["id_peserta"] ?>

						<option value="<?php echo $value["id_permohonan"] ?>" <?php if ($pecah["id_permohonan"] == $value["id_permohonan"]) echo "selected"; ?>>

							ID: <?php echo $value["id_peserta"]; ?>
						</option>
					<?php endforeach ?>
				</select>
			</div>


			<!-- <div class="form-group">
				<label>Tanggal Pengajuan</label>
				<input type="date" class="form-control" name="tanggal_permohonan" value="<?php echo $pecah['tanggal_permohonan']; ?>">
			</div>

			<?php
			$status_peserta = $pecah['status_peserta'];
			if ($status_peserta == 'Siswa') { ?>
			<div class="form-group">
				<label>Nomor Induk</label>
				<input type="text" class="form-control" name="nomor_kode" value="<?php echo $pecah['nomor_kode']; ?>">
			</div>
			<?php } ?>

			<?php
			$status_peserta = $pecah['status_peserta'];
			if ($status_peserta == 'Mahasiswa') { ?>
			<div class="form-group">
				<label>NPM</label>
				<input type="text" class="form-control" name="nomor_kode" value="<?php echo $pecah['nomor_kode']; ?>">
			</div>
			<?php } ?>

			<div class="form-group">
				<label>Program Studi</label>
				<input type="text" class="form-control" name="prodi" value="<?php echo $pecah['prodi']; ?>">
			</div>

			<div class="form-group">
				<label>Jurusan</label>
				<input type="text" class="form-control" name="jurusan" value="<?php echo $pecah['jurusan']; ?>">
			</div>

			<div class="form-group">
				<label>Keterampilan (Ceritakan keterampilan yang Anda dimiliki)</label>
				<textarea class="form-control" id="ckeditor" name="keterampilan" rows="5"><?php echo $pecah['keterampilan']; ?></textarea>
			</div>

			<div class="form-group">
				<label>Pengalaman (Ceritakan pengalaman yang Anda dimiliki)</label>
				<textarea class="form-control" id="ckeditor" name="pengalaman" rows="5"><?php echo $pecah['pengalaman']; ?></textarea>
			</div>

			
			<div class="form-group">
				<label>Bidang Tujuan</label>
				<select class="form-control" name="id_bidang">
					<option value="">--Nama Bidang--</option>
					<?php
					$data_bidang = array();

					$ambil2 = $koneksi->query("SELECT * FROM tb_bidang");
					while ($tiap2 = $ambil2->fetch_assoc()) {
						$data_bidang[] = $tiap2;
					}
					?>
					<?php foreach ($data_bidang as $key => $value): ?>
					<option value="<?php echo $value["id_bidang"] ?>" <?php if ($pecah["id_bidang"] == $value["id_bidang"]) echo "selected"; ?>>
						
						Nama Bidang: <?php echo $value["nama_bidang"]; ?>
					</option>
				<?php endforeach ?>
				</select>
			</div> -->

			<button class="btn btn-primary" name="ubah">Verifikasi</button>

			<button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<?php
if (isset($_POST['ubah'])) {
	$koneksi->query("UPDATE tb_penempatan_magang set status_magang='$_POST[status_magang]'  WHERE id_penempatan='$_GET[id]'");

	$koneksi->query("UPDATE tb_peserta set status_sekarang='$_POST[status_magang]'  WHERE id_peserta='$hasil'");
	// echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";

	echo "
	<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil diverifikasi.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=penempatan_magang';
			}
		});
	</script>";
}
?>