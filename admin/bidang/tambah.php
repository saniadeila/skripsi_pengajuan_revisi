<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tambah Data Bidang</title>
    <script src="ckeditor/ckeditor.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
</head>

<body>

    <div class="card shadow mb-4">
        <div class="card-header py-3" style="background-color: #ff8f8f;">
            <h6 class="m-0 font-weight-bold" style="color:black;">Tambah Data Bidang</h6>
        </div>

        <div class="card-body">
            <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                <div class="form-group">
                    <label>Kode Bidang</label>
                    <input type="text" class="form-control" name="kd_bidang" id="kd_bidang" required>
                </div>
                <div class="form-group">
                    <label>Nama Bidang</label>
                    <input type="text" class="form-control" name="nama_bidang" id="nama_bidang" required>
                </div>
                <div class="form-group">
                    <label>Kepala Bidang</label>
                    <input type="text" class="form-control" name="kabid" id="kabid" required>
                </div>
                <div class="form-group">
                    <label>Kuota Magang</label>
                    <input type="number" class="form-control" name="kuota" id="kuota" required>
                </div>
                <div class="form-group">
                    <label for="kualifikasi">Kualifikasi</label>
                    <textarea class="form-control" name="kualifikasi" id="kualifikasi" rows="4" required></textarea>
                </div>


                <button class="btn btn-primary" name="save">Simpan</button>
                <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
            </form>
        </div>
    </div>

    <script>
        // Fungsi untuk validasi form
        function validateForm() {
            var kdBidang = document.getElementById('kd_bidang').value;
            var namaBidang = document.getElementById('nama_bidang').value;
            var kabid = document.getElementById('kabid').value;

            if (kdBidang == "" || namaBidang == "" || kabid == "") {
                alert("Semua kolom (Kode Bidang, Nama Bidang, Kepala Bidang) harus diisi.");
                return false;
            }

            return true;
        }
    </script>

    <?php
    if (isset($_POST['save'])) {
        $koneksi->query("INSERT INTO tb_bidang (kd_bidang, nama_bidang, kabid, kuota, kualifikasi) VALUES('$_POST[kd_bidang]','$_POST[nama_bidang]','$_POST[kabid]','$_POST[kuota]','$_POST[kualifikasi]')");

        echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil disimpan.',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'index.php?page=bidang';
            }
        });
    </script>";
    }
    ?>

</body>

</html>