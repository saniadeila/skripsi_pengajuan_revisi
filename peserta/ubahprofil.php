<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Data Profil Saya</h6>
    </div>

    <div class="card-body">

		<?php

		$ambil=$koneksi->query("SELECT * FROM tb_peserta WHERE id_peserta='$_GET[id]'");
		$pecah=$ambil->fetch_assoc();

		?>


<form method="post" enctype="multipart/form-data">
    <table class="table table-bordered">
        <tr>
            <th scope="row">Username:</th>
            <td><input type="text" class="form-control" name="username" readonly value="<?php echo $pecah['username']; ?>"></td>
        </tr>

        <tr>
            <th scope="row">Password:</th>
            <td><input type="password" class="form-control" name="password" value="<?php echo $pecah['password']; ?>"></td>
        </tr>

        <tr>
            <th scope="row">Nama Lengkap:</th>
            <td><input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>"></td>
        </tr>

        <tr>
            <th scope="row">Jenis Kelamin:</th>
            <td><input type="text" class="form-control" name="jenis_kelamin" readonly value="<?php echo $pecah['jenis_kelamin']; ?>"></td>
        </tr>

        <tr>
            <th scope="row">Nomor Telepon:</th>
            <td><input type="text" class="form-control" name="telepon" value="<?php echo $pecah['telepon']; ?>"></td>
        </tr>

        <tr>
            <th scope="row">Alamat:</th>
            <td><textarea class="form-control" name="alamat" rows="4"><?php echo $pecah['alamat']; ?></textarea></td>
        </tr>

        <tr>
            <th scope="row">Email:</th>
            <td><input type="text" class="form-control" name="email" value="<?php echo $pecah['email']; ?>"></td>
        </tr>

        <tr>
            <th scope="row">Instansi:</th>
            <td><input type="text" class="form-control" name="instansi" readonly value="<?php echo $pecah['instansi']; ?>"></td>
        </tr>

        <tr>
            <th scope="row">Status Peserta:</th>
            <td><input type="text" class="form-control" name="status_peserta" readonly value="<?php echo $pecah['status_peserta']; ?>"></td>
        </tr>

    </table>

    <button class="btn btn-primary" name="ubah">Simpan</button>
</form>

	</div>
</div>

<?php
if (isset($_POST['ubah'])) 
{
	$koneksi->query("UPDATE tb_peserta set nama='$_POST[nama]', telepon='$_POST[telepon]', alamat='$_POST[alamat]', email='$_POST[email]', password='$_POST[password]' WHERE id_peserta='$_GET[id]'");
	echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
	echo "<meta http-equiv='refresh' content='1;url=index.php'>";
}
?>
