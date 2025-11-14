<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Permohonan Magang</h6>
    </div>

    <div class="card-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>Tanggal Pengajuan</label>
				<input type="date" class="form-control" name="tanggal_permohonan">
			</div>

			<?php 
              $status_peserta = $_SESSION['status_peserta'];
              if ($status_peserta == 'Siswa') { ?>
			<div class="form-group">
				<label>Nomor Induk</label>
				<input type="text" class="form-control" name="nomor_kode">
			</div>
			<?php } ?>

			<?php 
              $status_peserta = $_SESSION['status_peserta'];
              if ($status_peserta == 'Mahasiswa') { ?>
			<div class="form-group">
				<label>NPM</label>
				<input type="text" class="form-control" name="nomor_kode">
			</div>
			<?php } ?>

			<input type="hidden" class="form-control" name="id_peserta"  value="<?php echo $_SESSION['id_peserta']; ?>">


			<div class="form-group">
				<label>Program Studi</label>
				<input type="text" class="form-control" name="prodi">
			</div>

			<div class="form-group">
				<label>Jurusan</label>
				<input type="text" class="form-control" name="jurusan">
			</div>

			<div class="form-group">
				<label>Keterampilan (Ceritakan keterampilan yang Anda dimiliki)</label>
				<textarea class="form-control" id="ckeditor" name="keterampilan" rows="5"></textarea>
			</div>

			<div class="form-group">
				<label>Pengalaman (Ceritakan pengalaman yang Anda dimiliki)</label>
				<textarea class="form-control" id="ckeditor" name="pengalaman" rows="5"></textarea>
			</div>

			<div class="form-group">
				<label>Nama Bidang</label>
				<select class="form-control" name="id_bidang">
					<option value="">--Nama Bidang--</option>
					<?php $ambil3 = $koneksi->query("SELECT * FROM tb_bidang order by id_bidang asc;");
						while ($setiap2 = $ambil3->fetch_assoc()) { 
					?>
					<option value="<?php echo $setiap2["id_bidang"] ?>">Nama Bidang: <?php echo $setiap2["nama_bidang"]; ?></option>
					<?php } ?>
				</select>
			</div>
			
			<button class="btn btn-primary" name="save">Simpan</button>

			<button  onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
		</form>
	</div>
</div>
<script src="ckeditor/ckeditor.js"></script>

<?php
if (isset($_POST['save'])) 
{
	// $koneksi->query("INSERT INTO tb_permohonan_magang ('id_peserta') VALUES('1')");
	$koneksi->query("INSERT INTO tb_permohonan_magang (tanggal_permohonan, id_peserta, nomor_kode, prodi, jurusan, keterampilan, pengalaman, id_bidang, status) VALUES('$_POST[tanggal_permohonan]','$_POST[id_peserta]','$_POST[nomor_kode]','$_POST[prodi]','$_POST[jurusan]','$_POST[keterampilan]','$_POST[pengalaman]','$_POST[id_bidang]','Menunggu Verifikasi')");

	// echo "<div class='alert alert-info'>Data Tersimpan</div>";

	echo "<script>alert('Data Tersimpan');</script>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=permohonan_magang'>";
}
?>
