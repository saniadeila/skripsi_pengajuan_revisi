<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
		<h6 class="m-0 font-weight-bold " style="color:black;">Edit Data Pendamping</h6>
	</div>

	<div class="card-body">

		<?php

		$ambil = $koneksi->query("SELECT * FROM tb_pendamping WHERE id_pendamping='$_GET[id]'");
		$pecah = $ambil->fetch_assoc();

		?>


		<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>Username</label>
				<input type="text" class="form-control" name="username" value="<?php echo $pecah['username']; ?>">
			</div>

			<div class="form-group">
				<label>Password</label>
				<input type="password" class="form-control" name="password" value="<?php echo $pecah['password']; ?>">
			</div>

			<div class="form-group">
				<label>NIP</label>
				<input type="text" class="form-control" name="nip" value="<?php echo $pecah['nip']; ?>">
			</div>

			<div class="form-group">
				<label>Nama</label>
				<input type="text" class="form-control" name="nama_pendamping" value="<?php echo $pecah['nama_pendamping']; ?>">
			</div>

			<div class="form-group">
				<label>Tempat Lahir</label>
				<input type="text" class="form-control" name="tempat_lahir" value="<?php echo $pecah['tempat_lahir']; ?>">
			</div>

			<div class="form-group">
				<label>Tanggal Lahir</label>
				<input type="date" class="form-control" name="tanggal_lahir" value="<?php echo $pecah['tanggal_lahir']; ?>">
			</div>

			<div class="form-group">
				<label>Jenis Kelamin</label>
				<select class="form-control" name="jenis_kelamin" id="jenis_kelamin" required>
					<option value="Laki-Laki" <?php if ($pecah['jenis_kelamin'] == 'Laki-Laki') { ?> selected="selected" <?php } ?>>Laki-Laki</option>
					<option value="Perempuan" <?php if ($pecah['jenis_kelamin'] == 'Perempuan') { ?> selected="selected" <?php } ?>>Perempuan</option>
				</select>
			</div>

			<div class="form-group">
				<label>Agama</label>
				<select class="form-control" name="agama" id="agama" required>
					<option value="Islam" <?php if ($pecah['agama'] == 'Islam') { ?> selected="selected" <?php } ?>>Islam</option>
					<option value="Kristen Katolik" <?php if ($pecah['agama'] == 'Kristen Katolik') { ?> selected="selected" <?php } ?>>Kristen Katolik</option>
					<option value="Kristen Protestan" <?php if ($pecah['agama'] == 'Kristen Protestan') { ?> selected="selected" <?php } ?>>Kristen Protestan</option>
					<option value="Budha" <?php if ($pecah['agama'] == 'Budha') { ?> selected="selected" <?php } ?>>Budha</option>
					<option value="Hindu" <?php if ($pecah['agama'] == 'Hindu') { ?> selected="selected" <?php } ?>>Hindu</option>
					<option value="Khonghucu" <?php if ($pecah['agama'] == 'Khonghucu') { ?> selected="selected" <?php } ?>>Khonghucu</option>
				</select>
			</div>

			<div class="form-group">
				<label>Telepon</label>
				<input type="text" class="form-control" name="telepon" value="<?php echo $pecah['telepon']; ?>">
			</div>

			<div class="form-group">
				<label>Alamat</label>
				<input type="text" class="form-control" name="alamat" value="<?php echo $pecah['alamat']; ?>">
			</div>

			<div class="form-group">
				<label>Nama Bidang</label>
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
			</div>

			<div class="form-group">
				<label>Jabatan</label>
				<input type="text" class="form-control" name="jabatan" value="<?php echo $pecah['jabatan']; ?>">
			</div>

			<button class="btn btn-primary" name="ubah">Simpan</button>

			<button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<?php
if (isset($_POST['ubah'])) {
	$koneksi->query("UPDATE tb_pendamping set nip='$_POST[nip]', nama_pendamping='$_POST[nama_pendamping]', id_bidang='$_POST[id_bidang]', tempat_lahir='$_POST[tempat_lahir]', tanggal_lahir='$_POST[tanggal_lahir]', telepon='$_POST[telepon]', alamat='$_POST[alamat]', jenis_kelamin='$_POST[jenis_kelamin]', agama='$_POST[agama]', jabatan='$_POST[jabatan]', username='$_POST[username]', password='$_POST[password]' WHERE id_pendamping='$_GET[id]'");
	// echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";

	echo "
	<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil diperbaharui.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=pendamping';
			}
		});
	</script>";
}
?>