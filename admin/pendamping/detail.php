<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Detail Data Pendamping</h6>
    </div>

    <div class="card-body">

        <?php

        $ambil = $koneksi->query("SELECT * FROM tb_pendamping WHERE id_pendamping='$_GET[id]'");
        $pecah = $ambil->fetch_assoc();

        ?>


        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th scope="row" style="width: 200px;">Username:</th>
                    <td><?php echo $pecah['username']; ?></td>
                </tr>
                <tr>
                    <th scope="row" style="width: 200px;">NIP:</th>
                    <td><?php echo $pecah['nip']; ?></td>
                </tr>
                <tr>
                    <th scope="row">Nama:</th>
                    <td><?php echo $pecah['nama_pendamping']; ?></td>
                </tr>
                <tr>
                    <th scope="row">Tempat Lahir:</th>
                    <td><?php echo $pecah['tempat_lahir']; ?></td>
                </tr>
                <tr>
                    <th scope="row">Tanggal Lahir:</th>
                    <td><?php echo tgl_indo($pecah['tanggal_lahir']); ?></td>
                </tr>
                <tr>
                    <th scope="row">Jenis Kelamin:</th>
                    <td><?php echo $pecah['jenis_kelamin']; ?></td>
                </tr>
                <tr>
                    <th scope="row">Agama:</th>
                    <td><?php echo $pecah['agama']; ?></td>
                </tr>
                <tr>
                    <th scope="row">Telepon:</th>
                    <td><?php echo $pecah['telepon']; ?></td>
                </tr>
                <tr>
                    <th scope="row">Alamat:</th>
                    <td>
                        <textarea class="form-control" rows="3" readonly style="background-color: white; border: none; resize: none;"><?php echo $pecah['alamat']; ?></textarea>
                    </td>
                </tr>

                <tr>
                    <th scope="row">Nama Bidang:</th>
                    <td>
                        <?php
                        $data_bidang = array();
                        $ambil2 = $koneksi->query("SELECT * FROM tb_bidang");
                        while ($tiap2 = $ambil2->fetch_assoc()) {
                            $data_bidang[] = $tiap2;
                        }

                        foreach ($data_bidang as $key => $value):
                            if ($pecah["id_bidang"] == $value["id_bidang"]) {
                                echo "Nama Bidang: " . $value["nama_bidang"];
                            }
                        endforeach;
                        ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Jabatan:</th>
                    <td><?php echo $pecah['jabatan']; ?></td>
                </tr>
            </tbody>
        </table>

        <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>

    </div>
</div>

<?php
if (isset($_POST['ubah'])) {
    $koneksi->query("UPDATE tb_pendamping set nama='$_POST[nama]', fasilitas_pendamping='$_POST[fasilitas_pendamping]' WHERE id_pendamping='$_GET[id]'");
    echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
    echo "<meta http-equiv='refresh' content='1;url=index.php?page=pendamping'>";
}
?>