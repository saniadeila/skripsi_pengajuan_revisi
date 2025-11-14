<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
		<h6 class="m-0 font-weight-bold " style="color:black;">Edit Data Penilaian Peserta Magang</h6>
	</div>

	<div class="card-body">

		<?php

		$ambil = $koneksi->query("
		SELECT tb_nilai.*, tb_peserta.*
		FROM tb_nilai 
		JOIN tb_peserta ON tb_nilai.id_peserta = tb_peserta.id_peserta 
		WHERE id_nilai = '$_GET[id]'
		");
		$pecah = $ambil->fetch_assoc();


		?>


		<form method="post" enctype="multipart/form-data">

			<div class="form-group">
				<label>Tanggal Penilaian</label>
				<input type="date" class="form-control" name="tanggal_nilai" value="<?php echo $pecah['tanggal_nilai']; ?>">
			</div>

			<div class="form-group">
				<label>Data Peserta Magang</label>
				<select class="form-control" name="id_peserta">
					<option value="">--Data Peserta Magang--</option>
					<?php
					$ambil2 = $koneksi->query("SELECT * FROM tb_peserta, tb_permohonan_magang, tb_penempatan_magang where tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_penempatan_magang.status_magang = 'Magang Selesai'");
					while ($value = $ambil2->fetch_assoc()):
						$selected = ($pecah['id_peserta'] == $value['id_peserta']) ? 'selected' : '';
					?>
						<option value="<?php echo $value['id_peserta']; ?>" <?php echo $selected; ?>>
							Nama Peserta: <?php echo $value['nama']; ?> - Jurusan: <?php echo $value['jurusan']; ?>
						</option>
					<?php endwhile; ?>
				</select>

				<br>
				<div class="form-group">
					<label>Nilai Peserta Magang</label>
					<input type="number" class="form-control" name="nilai" value="<?php echo $pecah['nilai']; ?>">
				</div>

				<div class="form-group">
					<label>Keterangan</label>
					<textarea class="form-control" id="ckeditor" name="keterangan" rows="5"><?php echo $pecah['keterangan']; ?></textarea>
				</div>

				<button class="btn btn-primary" name="ubah">Simpan</button>

				<button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>

<?php
if (isset($_POST['ubah'])) {
	$koneksi->query("UPDATE tb_nilai SET 
	tanggal_nilai = '$_POST[tanggal_nilai]', 
	id_peserta = '$_POST[id_peserta]', 
	nilai = '$_POST[nilai]', 
	keterangan = '$_POST[keterangan]' 
	WHERE id_nilai = '$_GET[id]'");


	echo "<script>alert('Data Berhasil Diubah');</script>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=nilai'>";
}
?>