<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Detail Data Absensi Magang</h6>
    </div>

    <div class="card-body">

        <?php

        $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_absensi, tb_bidang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_absensi.id_peserta = tb_peserta.id_peserta AND tb_absensi.id_absensi ='$_GET[id]'");
        $pecah = $ambil->fetch_assoc();

        ?>


        <form method="post" enctype="multipart/form-data">
            <table class="table table-bordered">
                <tr>
                    <th scope="row">Tanggal Absensi:</th>
                    <td><span><?php echo tgl_indo($pecah['tanggal_absensi']); ?></span></td>
                </tr>

                <?php
                $status_peserta = $pecah['status_peserta'];
                if ($status_peserta == 'Siswa') { ?>
                    <tr>
                        <td><label for="nomor_kode">Nomor Induk:</label></td>
                        <td><span><?php echo $pecah['nomor_kode']; ?></span></td>
                    </tr>
                <?php } ?>

                <?php
                if ($status_peserta == 'Mahasiswa') { ?>
                    <tr>
                        <td><label for="nomor_kode">NPM:</label></td>
                        <td><span><?php echo $pecah['nomor_kode']; ?></span></td>
                    </tr>
                <?php } ?>

                <tr>
                    <td><label for="nama">Nama:</label></td>
                    <td><span><?php echo $pecah['nama']; ?></span></td>
                </tr>

                <tr>
                    <td><label for="prodi">Program Studi:</label></td>
                    <td><span><?php echo $pecah['prodi']; ?></span></td>
                </tr>

                <tr>
                    <td><label for="jurusan">Jurusan:</label></td>
                    <td><span><?php echo $pecah['jurusan']; ?></span></td>
                </tr>

                <tr>
                    <td><label for="id_bidang">Bidang Magang:</label></td>
                    <td>
                        <span>
                            <?php
                            $data_bidang = array();
                            $ambil2 = $koneksi->query("SELECT * FROM tb_bidang");
                            while ($tiap2 = $ambil2->fetch_assoc()) {
                                $data_bidang[] = $tiap2;
                            }
                            foreach ($data_bidang as $value) {
                                if ($pecah["id_bidang"] == $value["id_bidang"]) {
                                    echo $value["nama_bidang"];
                                }
                            }
                            ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <th scope="row">Status Absensi:</th>
                    <td><span><?php echo $pecah['absensi']; ?></span></td>
                </tr>
                <tr>
                    <th scope="row">Keterangan:</th>
                    <td>
                        <textarea class="form-control" style="background-color: white; border: none; resize: none;" id="keterangan" name="keterangan" rows="5" readonly style="background-color: white;"><?php echo $pecah['keterangan']; ?></textarea>
                    </td>

            </table>

            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
        </form>

    </div>
</div>

<?php
if (isset($_POST['ubah'])) {
    $koneksi->query("UPDATE tb_pendamping set nama='$_POST[nama]', fasilitas_pendamping='$_POST[fasilitas_pendamping]' WHERE id_pendamping='$_GET[id]'");
    echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
    echo "<meta http-equiv='refresh' content='1;url=index.php?page=pendamping'>";
}
?>