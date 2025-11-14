<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Kegiatan Magang</h6>
    </div>

    <div class="card-body">
        <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Tanggal Kegiatan</label>
                <input type="date" class="form-control" name="tanggal_kegiatan" id="tanggal_kegiatan" required>
            </div>

            <div class="form-group">
                <label>Kegiatan (Isi dengan kegiatan yang dilakukan hari ini selama magang)</label>
                <textarea class="form-control" id="kegiatan" name="kegiatan" rows="5"></textarea>
            </div>

            <div class="form-group">
                <label>Bukti Kegiatan</label>
                <input type="file" class="form-control" name="bukti" id="bukti" accept="image/*">
                <p>*format yang digunakan hanya berupa gambar</p>
            </div>

            <button class="btn btn-primary" name="save">Simpan</button>

            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
        </form>
    </div>

    <script>
        // Fungsi untuk validasi form
        function validateForm() {
            // Mengambil nilai dari input field
            var tanggalKegiatan = document.getElementById('tanggal_kegiatan').value;
            var kegiatan = document.getElementById('kegiatan').value;
            var bukti = document.getElementById("bukti");
            var file = bukti.files[0];

            // Validasi untuk tanggal kegiatan
            if (tanggalKegiatan == "") {
                alert("Tanggal Kegiatan tidak boleh kosong.");
                return false;
            }

            // Validasi untuk kegiatan
            if (kegiatan.trim() == "") {
                alert("Kegiatan tidak boleh kosong.");
                return false;
            }

            // Validasi untuk bukti
            if (!file) {
                alert("Bukti kegiatan tidak boleh kosong.");
                return false;
            }

            var validImageTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];
            if (validImageTypes.indexOf(file.type) === -1) {
                alert("Hanya file gambar yang diperbolehkan (JPEG, PNG, GIF, atau WebP).");
                return false;
            }

            return true; // Jika semua validasi lolos, form dapat disubmit
        }
    </script>

</div>
<script src="ckeditor/ckeditor.js"></script>
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<?php
if (isset($_POST['save'])) {
    $nama = $_FILES['bukti']['name'];
    $lokasi = $_FILES['bukti']['tmp_name'];

    if (!empty($lokasi)) {
        move_uploaded_file($lokasi, "../bukti/" . $nama);
        $koneksi->query("INSERT INTO tb_kegiatan_magang (tanggal_kegiatan, id_peserta, kegiatan, bukti) VALUES('$_POST[tanggal_kegiatan]','$_SESSION[id_peserta]','$_POST[kegiatan]','$nama')");
    } else {
        $koneksi->query("INSERT INTO tb_kegiatan_magang (tanggal_kegiatan, id_peserta, kegiatan) VALUES('$_POST[tanggal_kegiatan]','$_SESSION[id_peserta]','$_POST[kegiatan]')");
    }

    echo "<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil disimpan.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=kegiatan_magang';
			}
		});
	</script>";
}
?>