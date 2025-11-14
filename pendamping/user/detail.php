<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Detail Data User</h6>
    </div>

    <div class="card-body">

        <?php

        $ambil = $koneksi->query("SELECT * FROM tb_peserta WHERE id_peserta='$_GET[id]'");
        $pecah = $ambil->fetch_assoc();

        ?>

        <table class="table table-bordered">
            <tr>
                <th>Nama Lengkap :</th>
                <td><?php echo $pecah['nama']; ?></td>
            </tr>
            <tr>
                <th>Jenis Kelamin :</th>
                <td><?php echo $pecah['jenis_kelamin']; ?></td>
            </tr>
            <tr>
                <th>Telepon :</th>
                <td><?php echo $pecah['telepon']; ?></td>
            </tr>
            <tr>
                <th>Email :</th>
                <td><?php echo $pecah['email']; ?></td>
            </tr>
            <tr>
                <th>Alamat :</th>
                <td>
                    <textarea class="form-control" rows="3" readonly style="background-color: white; border: none; resize: none;"><?php echo $pecah['alamat']; ?></textarea>
                </td>
            </tr>
            <tr>
                <th>Instansi :</th>
                <td><?php echo $pecah['instansi']; ?></td>
            </tr>
            <tr>
                <th>Status Peserta :</th>
                <td><?php echo $pecah['status_peserta']; ?></td>
            </tr>
        </table>
        <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
    </div>
</div>

<?php
if (isset($_POST['ubah'])) {
    $koneksi->query("UPDATE tb_peserta set nama='$_POST[nama]', fasilitas_peserta='$_POST[fasilitas_peserta]' WHERE id_peserta='$_GET[id]'");
    echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
    echo "<meta http-equiv='refresh' content='1;url=index.php?page=peserta'>";
}
?>