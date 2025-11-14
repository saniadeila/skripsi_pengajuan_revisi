<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Detail Data Bidang</title>
</head>

<body>

    <div class="card shadow mb-4">
        <div class="card-header py-3" style="background-color: #ff8f8f;">
            <h6 class="m-0 font-weight-bold" style="color:black;">Detail Data Bidang</h6>
        </div>

        <div class="card-body">

            <?php
            $ambil = $koneksi->query("SELECT * FROM tb_bidang WHERE id_bidang='$_GET[id]'");
            $pecah = $ambil->fetch_assoc();
            ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col" style="width: 200px;">Kode Bidang :</th>
                        <td><?php echo $pecah['kd_bidang']; ?></td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Nama Bidang :</th>
                        <td><?php echo $pecah['nama_bidang']; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Kepala Bidang :</th>
                        <td><?php echo $pecah['kabid']; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Kuota Magang :</th>
                        <td><?php echo $pecah['kuota']; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Kualifikasi :</th>
                        <td>
                            <textarea class="form-control" name="kualifikasi" id="kualifikasi" rows="4" style="background-color: white;" required><?php echo $pecah['kualifikasi']; ?></textarea>
                        </td>
                    </tr>

                </tbody>
            </table>

            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>

        </div>
    </div>

    <?php
    if (isset($_POST['ubah'])) {
        $koneksi->query("UPDATE tb_bidang set nama='$_POST[nama]', fasilitas_bidang='$_POST[fasilitas_bidang]' WHERE id_bidang='$_GET[id]'");
        echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
        echo "<meta http-equiv='refresh' content='1;url=index.php?page=bidang'>";
    }
    ?>

</body>

</html>