<?php
// Tempatkan ini di atas
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

?>

<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
		<h6 class="m-0 font-weight-bold " style="color:black;">Verifikasi Data Permohonan Magang</h6>
	</div>

	<div class="card-body">

		<?php

		$ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_peserta WHERE tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_permohonan='$_GET[id]'");
		$pecah = $ambil->fetch_assoc();

		?>


		<form method="post" enctype="multipart/form-data">


			<div class="form-group">
				<label>Status Permohonan</label>
				<select class="form-control" name="status" id="status" required>
					<option value="Menunggu Verifikasi" <?php if ($pecah['status'] == 'Menunggu Verifikasi') { ?> selected="selected" <?php } ?>>Menunggu Verifikasi</option>
					<option value="Diterima" <?php if ($pecah['status'] == 'Diterima') { ?> selected="selected" <?php } ?>>Diterima</option>
					<option value="Ditolak" <?php if ($pecah['status'] == 'Ditolak') { ?> selected="selected" <?php } ?>>Ditolak</option>
				</select>
			</div>

			<div class="form-group">
				<label>Keterangan (Sebab Diterima/ Ditolak)</label>
				<textarea class="form-control" id="ckeditor" name="keterangan" rows="5"><?php echo $pecah['keterangan']; ?></textarea>
			</div>

			<div class="form-group">
				<label>Bidang Penempatan Magang (Di isi apabila status diterima)</label>
				<select class="form-control" name="id_bidang" style="background-color: white;">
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

			<div class="form-group">
				<label>Surat Balasan Magang</label>
				<input type="file" class="form-control" name="surat_balasan" accept="application/pdf">
				<p>*format Dokumen yang digunakan hanya PDF</p>
			</div>

			<input type="hidden" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>">

			<input type="hidden" class="form-control" name="id_peserta" value="<?php echo $pecah['id_peserta']; ?>">
			<input type="hidden" class="form-control" name="email" value="<?php echo $pecah['email']; ?>">
			<input type="hidden" class="form-control" name="username" value="<?php echo $pecah['nomor_kode']; ?>">
			<input type="hidden" class="form-control" name="password" value="<?php echo rand(10000, 99999); ?>">



			<button class="btn btn-primary" name="ubah">Verifikasi</button>

			<button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>
<?php
if (isset($_POST['ubah'])) {

	$status = $_POST['status'];

	// Cegah proses jika status adalah "Menunggu Verifikasi"
	if (strtolower($status) == 'menunggu verifikasi') {
		echo "<script>alert('Status tidak dapat diubah ke \"Menunggu Verifikasi\". Silakan pilih status lain.');</script>";
		echo "<meta http-equiv='refresh' content='1;url=index.php?page=permohonan_magang'>";
		exit;
	}

	$nama_file = $_FILES['surat_balasan']['name'];
	$lokasi = $_FILES['surat_balasan']['tmp_name'];

	if (!empty($lokasi)) {
		$ext = pathinfo($nama_file, PATHINFO_EXTENSION); // ambil ekstensi file
		$nama_baru = uniqid('balasan_', true) . '.' . $ext; // nama file acak

		move_uploaded_file($lokasi, "../surat_magang/" . $nama_baru);

		// $koneksi->query("UPDATE tb_peserta 
		// 				 SET status_sekarang = 'Sedang Magang' 
		// 				 WHERE id_peserta = '$_POST[id_peserta]'");

		$koneksi->query("UPDATE tb_peserta 
SET username = '$_POST[username]', 
	password = '$_POST[password]' 
WHERE id_peserta = '$_POST[id_peserta]'");

		$koneksi->query("UPDATE tb_permohonan_magang 
						 SET status = '$status', 
							 keterangan = '$_POST[keterangan]', 
							 id_bidang = '$_POST[id_bidang]', 
							 surat_balasan = '$nama_baru' 
						 WHERE id_permohonan = '$_GET[id]'");

		
	} else {
		$koneksi->query("UPDATE tb_peserta 
SET username = '$_POST[username]', 
	password = '$_POST[password]' 
WHERE id_peserta = '$_POST[id_peserta]'");
		$koneksi->query("UPDATE tb_permohonan_magang 
						 SET status = '$status', 
							 keterangan = '$_POST[keterangan]', 
							 id_bidang = '$_POST[id_bidang]' 
						 WHERE id_permohonan = '$_GET[id]'");
	}

	// ✅ Tambahan: Update username dan password ke tb_peserta
	

	// Email
	$tesmail = $_POST['email'];
	$nama = $_POST['nama'];
	$username = $_POST['username'];
	$password = $_POST['password'];

	$mail = new PHPMailer(true);

	try {
		$mail->isSMTP();
		$mail->Host       = 'smtp.gmail.com';
		$mail->SMTPAuth   = true;
		$mail->Username   = 'layananmail2@gmail.com';
		$mail->Password   = 'xgqxcdjzldeyjqxo';
		$mail->SMTPSecure = 'ssl';
		$mail->Port       = 465;

		$mail->setFrom('layananmail2@gmail.com', 'DPPKBPM Kota Banjarmasin');
		$mail->addAddress($tesmail);
		$mail->isHTML(true);
		$mail->Subject = 'Status Permohonan Magang';

		if (strtolower($status) == 'ditolak') {
			$mail->Body = "
				<p>Yth. <strong>$nama</strong>,</p>
				<p>Dengan ini kami sampaikan bahwa <strong>permohonan magang Anda <u>DITOLAK</u></strong>.</p>
				<p>Silakan hubungi kami untuk informasi lebih lanjut.</p>
				<p>Terima kasih.</p>
			";
		} else {
			$mail->Body = "
				<p>Yth. <strong>$nama</strong>,</p>
				<p>Dengan ini kami informasikan bahwa Status Permohonan Magang Anda adalah:  <strong>$status</strong>.</p>
				<p>Silakan login untuk melihat detail informasi akun Anda:</p>
				<ul>
					<li>Username: <strong>$username</strong></li>
					<li>Password: <strong>$password</strong></li>
				</ul>
				<p>Gunakan tautan berikut untuk login: <a href='http://localhost/skripsi_sania/peserta/login.php'>Login Aplikasi</a></p>
				<p>Terima kasih.</p>
			";
		}

		$mail->send();
		echo "<script>alert('Data berhasil diverifikasi dan pesan terkirim ke email peserta');</script>";
		echo "<meta http-equiv='refresh' content='1;url=index.php?page=permohonan_magang'>";
	} catch (Exception $e) {
		echo "Email gagal dikirim. Error: {$mail->ErrorInfo}";
	}
}
?>