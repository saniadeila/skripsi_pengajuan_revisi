<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
		<h6 class="m-0 font-weight-bold" style="color:black;">Data Profil Saya</h6>
	</div>

	<div class="card-body">
		<?php
		$ambil = $koneksi->query("SELECT * FROM tb_user WHERE id_user='$_GET[id]'");
		$pecah = $ambil->fetch_assoc();
		?>

		<form method="post" enctype="multipart/form-data">
			<table class="table table-bordered">
				<tr>
					<th>Username</th>
					<td><input type="text" class="form-control" name="username" readonly value="<?php echo $pecah['username']; ?>"></td>
				</tr>
				<tr>
					<th>Password</th>
					<td><input type="password" class="form-control" name="password" value="<?php echo $pecah['password']; ?>"></td>
				</tr>
				<tr>
					<th>Nama Lengkap</th>
					<td><input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>"></td>
				</tr>
				<tr>
					<th>Tanggal Lahir</th>
					<td><input type="date" class="form-control" name="tanggal_lahir" value="<?php echo $pecah['tanggal_lahir']; ?>"></td>
				</tr>
				<tr>
					<th>Nomor Telepon</th>
					<td><input type="text" class="form-control" name="telepon" value="<?php echo $pecah['telepon']; ?>"></td>
				</tr>
				<tr>
					<th>Alamat</th>
					<td><input type="text" class="form-control" name="alamat" value="<?php echo $pecah['alamat']; ?>"></td>
				</tr>
				<tr>
					<th>Email</th>
					<td><input type="email" class="form-control" name="email" value="<?php echo $pecah['email']; ?>"></td>
				</tr>
				<tr>
					<th>Bidang</th>
					<td><input type="text" class="form-control" name="bidang" value="<?php echo $pecah['bidang']; ?>"></td>
				</tr>
				<tr>
					<td colspan="2">
						<button class="btn btn-primary" name="ubah">Simpan</button>
					</td>
				</tr>
			</table>
		</form>

		<?php
		if (isset($_POST['ubah'])) {
			$koneksi->query("UPDATE tb_user SET 
                nama='$_POST[nama]', 
                telepon='$_POST[telepon]', 
                alamat='$_POST[alamat]', 
                email='$_POST[email]', 
                password='$_POST[password]', 
                bidang='$_POST[bidang]', 
                tanggal_lahir='$_POST[tanggal_lahir]' 
                WHERE id_user = '$_GET[id]'");

			echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data berhasil diubah.',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'index.php';
                    }
                });
            </script>";
		}
		?>
	</div>
</div>