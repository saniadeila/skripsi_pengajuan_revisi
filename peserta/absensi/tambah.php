<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Absensi Magang</h6>
    </div>

    <div class="card-body">
        <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Tanggal Absensi</label>
                <input type="date" class="form-control" name="tanggal_absensi" id="tanggal_absensi" required>
            </div>

            <div class="form-group">
                <label>Status Absensi</label>
                <select class="form-control" name="absensi" id="absensi" required>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan (Isi jika status absensi Izin)</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="5"></textarea>
            </div>

            <button class="btn btn-primary" name="save">Simpan</button>

            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
        </form>
    </div>

    <script>
        // Fungsi untuk validasi form
        function validateForm() {
            // Mengambil nilai dari input field
            var tanggal_absensi = document.getElementById('tanggal_absensi').value;
            var absensi = document.getElementById('absensi').value;
            var keterangan = document.getElementById('keterangan').value;

            // Validasi untuk tanggal kegiatan
            if (tanggal_absensi == "") {
                alert("Tanggal Absensi tidak boleh kosong.");
                return false;
            }

            // Validasi untuk absensi
            if (absensi.trim() == "") {
                alert("Absensi tidak boleh kosong.");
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

    $koneksi->query("INSERT INTO tb_absensi(tanggal_absensi, id_peserta, absensi, keterangan) VALUES('$_POST[tanggal_absensi]','$_SESSION[id_peserta]','$_POST[absensi]','$_POST[keterangan]')");

    echo "<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil disimpan.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=absensi';
			}
		});
	</script>";
}
?>