<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Pendamping</h6>
    </div>

    <div class="card-body">
        <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Username</label>
                <input type="text" class="form-control" name="username" id="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>

            <div class="form-group">
                <label>NIP</label>
                <input type="text" class="form-control" name="nip" id="nip" required>
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control" name="nama_pendamping" id="nama_pendamping" required>
            </div>

            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" class="form-control" name="tempat_lahir" id="tempat_lahir" required>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" class="form-control" name="tanggal_lahir" id="tanggal_lahir" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select class="form-control" name="jenis_kelamin" id="jenis_kelamin" required>
                    <option value="">--Pilih Jenis Kelamin--</option>
                    <option value="Laki-Laki">Laki-Laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Agama</label>
                <select class="form-control" name="agama" id="agama" required>
                    <option value="">--Pilih Agama--</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen Katolik">Kristen Katolik</option>
                    <option value="Kristen Protestan">Kristen Protestan</option>
                    <option value="Budha">Budha</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Khonghucu">Khonghucu</option>
                </select>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" class="form-control" name="telepon" id="telepon" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea class="form-control" name="alamat" id="alamat" style="height: 150px; width: 100%;" required></textarea>
            </div>

            <div class="form-group">
                <label>Nama Bidang</label>
                <select class="form-control" name="id_bidang" id="id_bidang" required>
                    <option value="">--Pilih Nama Bidang--</option>
                    <?php
                    $ambil3 = $koneksi->query("SELECT * FROM tb_bidang order by id_bidang asc;");
                    while ($setiap2 = $ambil3->fetch_assoc()) {
                    ?>
                        <option value="<?php echo $setiap2["id_bidang"] ?>">Nama Bidang: <?php echo $setiap2["nama_bidang"]; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" class="form-control" name="jabatan" id="jabatan" required>
            </div>

            <button class="btn btn-primary" name="save">Simpan</button>

            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
        </form>
    </div>

    <script>
        // Fungsi untuk validasi form
        function validateForm() {
            // Mengambil nilai dari input field
            var nip = document.getElementById('nip').value;
            var namaPendamping = document.getElementById('nama_pendamping').value;
            var tempatLahir = document.getElementById('tempat_lahir').value;
            var tanggalLahir = document.getElementById('tanggal_lahir').value;
            var jenisKelamin = document.getElementById('jenis_kelamin').value;
            var agama = document.getElementById('agama').value;
            var telepon = document.getElementById('telepon').value;
            var alamat = document.getElementById('alamat').value;
            var idBidang = document.getElementById('id_bidang').value;
            var jabatan = document.getElementById('jabatan').value;

            // Validasi untuk setiap field
            if (nip == "") {
                alert("NIP tidak boleh kosong.");
                return false;
            }
            if (namaPendamping == "") {
                alert("Nama tidak boleh kosong.");
                return false;
            }
            if (tempatLahir == "") {
                alert("Tempat Lahir tidak boleh kosong.");
                return false;
            }
            if (tanggalLahir == "") {
                alert("Tanggal Lahir tidak boleh kosong.");
                return false;
            }
            if (jenisKelamin == "") {
                alert("Jenis Kelamin harus dipilih.");
                return false;
            }
            if (agama == "") {
                alert("Agama harus dipilih.");
                return false;
            }
            if (telepon == "") {
                alert("Telepon tidak boleh kosong.");
                return false;
            }
            if (alamat == "") {
                alert("Alamat tidak boleh kosong.");
                return false;
            }
            if (idBidang == "") {
                alert("Nama Bidang harus dipilih.");
                return false;
            }
            if (jabatan == "") {
                alert("Jabatan tidak boleh kosong.");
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
    $koneksi->query("INSERT INTO tb_pendamping (nip, nama_pendamping, id_bidang, tempat_lahir, tanggal_lahir, telepon, alamat, jenis_kelamin, agama, jabatan, username, password) VALUES('$_POST[nip]','$_POST[nama_pendamping]','$_POST[id_bidang]','$_POST[tempat_lahir]','$_POST[tanggal_lahir]','$_POST[telepon]','$_POST[alamat]','$_POST[jenis_kelamin]','$_POST[agama]','$_POST[jabatan]','$_POST[username]','$_POST[password]')");
    // echo "<div class='alert alert-info'>Data Tersimpan</div>";

    echo "<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil disimpan.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=pendamping';
			}
		});
	</script>";
}
?>