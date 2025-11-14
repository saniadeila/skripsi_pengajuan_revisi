<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Penilaian Peserta Magang</h6>
    </div>

    <div class="card-body">
        <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Tanggal Penilaian</label>
                <input type="date" class="form-control" name="tanggal_nilai" id="tanggal_nilai" required>
            </div>

            <div class="form-group">
                <label>Data Peserta Magang</label>
                <select class="form-control" name="id_peserta" id="nilai" required>
                    <option value="">--Data Peserta Magang--</option>
                    <?php $ambil3 = $koneksi->query("SELECT * FROM tb_peserta, tb_permohonan_magang, tb_penempatan_magang where tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_penempatan_magang.status_magang = 'Magang Selesai'");
                    while ($setiap2 = $ambil3->fetch_assoc()) {
                    ?>
                        <?php $hasil = $setiap2["id_peserta"] ?>

                        <option value="<?php echo $setiap2["id_peserta"] ?>">Nama Peserta: <?php echo $setiap2["nama"]; ?> - Jurusan: <?php echo $setiap2["jurusan"] ?></option>

                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Nilai Peserta Magang</label>
                <input type="number" class="form-control" name="nilai" id="nilai" required>
            </div>

            <div class="form-group">
                <label>Keterangan Penilaian</label>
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
            var tanggal_nilai = document.getElementById('tanggal_nilai').value;
            var nilai = document.getElementById('nilai').value;
            var keterangan = document.getElementById('keterangan').value;
            var id_peserta = document.getElementById('id_peserta').value;

            // Validasi untuk tanggal kegiatan
            if (tanggal_nilai == "") {
                alert("Tanggal penilaian tidak boleh kosong.");
                return false;
            }

            if (id_peserta == "") {
                alert("Peserta magang tidak boleh kosong.");
                return false;
            }

            // Validasi untuk nilai
            if (nilai.trim() == "") {
                alert("Nilai peserta magang tidak boleh kosong.");
                return false;
            }

            // Validasi untuk keterangan
            if (keterangan.trim() == "") {
                alert("Keterangan penilaian tidak boleh kosong.");
                return false;
            }

            return true; // Jika semua validasi lolos, form dapat disubmit
        }
    </script>

</div>
<script src="ckeditor/ckeditor.js"></script>

<?php
if (isset($_POST['save'])) {

    $koneksi->query("INSERT INTO tb_nilai(tanggal_nilai, id_peserta, nilai, keterangan) VALUES('$_POST[tanggal_nilai]','$_POST[id_peserta]','$_POST[nilai]','$_POST[keterangan]')");

    echo "<script>alert('Data Tersimpan');</script>";
    echo "<meta http-equiv='refresh' content='1;url=index.php?page=nilai'>";
}
?>