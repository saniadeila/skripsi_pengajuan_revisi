<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Permohonan Magang</h6>
    </div>

	<div class="card-body">
    <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
        <div class="form-group">
            <label>Tanggal Pengajuan</label>
            <input type="date" class="form-control" name="tanggal_permohonan" id="tanggal_permohonan">
        </div>

        <?php 
        $status_peserta = $_SESSION['status_peserta'];
        if ($status_peserta == 'Siswa') { ?>
        <div class="form-group">
            <label>Nomor Induk</label>
            <input type="text" class="form-control" name="nomor_kode" id="nomor_kode">
        </div>
        <?php } ?>

        <?php 
        $status_peserta = $_SESSION['status_peserta'];
        if ($status_peserta == 'Mahasiswa') { ?>
        <div class="form-group">
            <label>NPM</label>
            <input type="text" class="form-control" name="nomor_kode" id="nomor_kode">
        </div>
        <?php } ?>

        <input type="hidden" class="form-control" name="id_peserta" value="<?php echo $_SESSION['id_peserta']; ?>">

        <div class="form-group">
            <label>Program Studi</label>
            <input type="text" class="form-control" name="prodi" id="prodi">
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" class="form-control" name="jurusan" id="jurusan">
        </div>

        <div class="form-group">
            <label>Keterampilan (Ceritakan keterampilan yang Anda dimiliki)</label>
            <textarea class="form-control" name="keterampilan" id="keterampilan" rows="5"></textarea>
        </div>

        <div class="form-group">
            <label>Pengalaman (Ceritakan pengalaman yang Anda dimiliki)</label>
            <textarea class="form-control" name="pengalaman" id="pengalaman" rows="5"></textarea>
        </div>

        <div class="form-group">
            <label>Surat Permohonan Magang</label>
            <input type="file" class="form-control" name="surat_magang" id="surat_magang" accept="application/pdf">
            <p>*format Dokumen yang digunakan hanya PDF</p>
        </div>

        <button class="btn btn-primary" name="save">Simpan</button>

        <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
    </form>
</div>

<script>
// Fungsi untuk validasi form
function validateForm() {
    // Mengambil nilai dari input field
    var tanggalPermohonan = document.getElementById('tanggal_permohonan').value;
    var nomorKode = document.getElementById('nomor_kode').value;
    var prodi = document.getElementById('prodi').value;
    var jurusan = document.getElementById('jurusan').value;
    var keterampilan = document.getElementById('keterampilan').value;
    var pengalaman = document.getElementById('pengalaman').value;
    var suratMagang = document.getElementById('surat_magang').value;

    // Validasi untuk setiap field
    if (tanggalPermohonan == "") {
        alert("Tanggal Pengajuan tidak boleh kosong.");
        return false;
    }
    if (nomorKode == "") {
        alert("Nomor Kode (NIP/NPM) tidak boleh kosong.");
        return false;
    }
    if (prodi == "") {
        alert("Program Studi tidak boleh kosong.");
        return false;
    }
    if (jurusan == "") {
        alert("Jurusan tidak boleh kosong.");
        return false;
    }
    if (keterampilan == "") {
        alert("Keterampilan tidak boleh kosong.");
        return false;
    }
    if (pengalaman == "") {
        alert("Pengalaman tidak boleh kosong.");
        return false;
    }
    if (suratMagang == "") {
        alert("Surat Permohonan Magang tidak boleh kosong.");
        return false;
    }

    // Validasi format file PDF
    var allowedExtensions = /(\.pdf)$/i;
    if (!allowedExtensions.exec(suratMagang)) {
        alert("Format file surat permohonan hanya boleh PDF.");
        return false;
    }

    return true; // Jika semua validasi lolos, form dapat disubmit
}
</script>

</div>
<script src="ckeditor/ckeditor.js"></script>


<?php
if (isset($_POST['save'])) 
{
	$nama = $_FILES['surat_magang']['name'];
	$lokasi = $_FILES['surat_magang']['tmp_name'];

	if (!empty($lokasi)) 
	{
		move_uploaded_file($lokasi, "../surat_magang/".$nama);
		$koneksi->query("INSERT INTO tb_permohonan_magang (tanggal_permohonan, id_peserta, nomor_kode, prodi, jurusan, keterampilan, pengalaman, status, surat_magang) VALUES('$_POST[tanggal_permohonan]','$_POST[id_peserta]','$_POST[nomor_kode]','$_POST[prodi]','$_POST[jurusan]','$_POST[keterampilan]','$_POST[pengalaman]','Menunggu Verifikasi','$nama')");
	}
	else 
	{
		$koneksi->query("INSERT INTO tb_permohonan_magang (tanggal_permohonan, id_peserta, nomor_kode, prodi, jurusan, keterampilan, pengalaman, status) VALUES('$_POST[tanggal_permohonan]','$_POST[id_peserta]','$_POST[nomor_kode]','$_POST[prodi]','$_POST[jurusan]','$_POST[keterampilan]','$_POST[pengalaman]','Menunggu Verifikasi')");
	}

	// $koneksi->query("INSERT INTO tb_permohonan_magang ('id_peserta') VALUES('1')");
	

	// echo "<div class='alert alert-info'>Data Tersimpan</div>";

	echo "<script>alert('Data Tersimpan');</script>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=permohonan_magang'>";
}
?>
