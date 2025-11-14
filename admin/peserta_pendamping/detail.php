<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Detail Data Permohonan Magang</h6>
    </div>

    <div class="card-body">

        <?php

        $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_peserta WHERE tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_permohonan_magang.id_permohonan ='$_GET[id]'");
        $pecah = $ambil->fetch_assoc();

        ?>


        <table class="table table-bordered">
            <tr>
                <th>Tanggal Pengajuan :</th>
                <td><?php echo tgl_indo($pecah['tanggal_permohonan']); ?></td>
            </tr>

            <?php
            $status_peserta = $pecah['status_peserta'];
            if ($status_peserta == 'Siswa') { ?>
                <tr>
                    <th>Nomor Induk :</th>
                    <td><?php echo $pecah['nomor_kode']; ?></td>
                </tr>
            <?php } ?>

            <?php
            if ($status_peserta == 'Mahasiswa') { ?>
                <tr>
                    <th>NPM :</th>
                    <td><?php echo $pecah['nomor_kode']; ?></td>
                </tr>
            <?php } ?>

            <tr>
                <th>Nama :</th>
                <td><?php echo $pecah['nama']; ?></td>
            </tr>

            <tr>
                <th>Telepon :</th>
                <td><?php echo $pecah['telepon']; ?></td>
            </tr>

            <tr>
                <th>Program Studi :</th>
                <td><?php echo $pecah['prodi']; ?></td>
            </tr>

            <tr>
                <th>Jurusan :</th>
                <td><?php echo $pecah['jurusan']; ?></td>
            </tr>

            <tr>
                <th>Keterampilan :</th>
                <td><?php echo $pecah['keterampilan']; ?></td>
            </tr>

            <tr>
                <th>Pengalaman :</th>
                <td>
                    <textarea class="form-control" id="ckeditor" name="pengalaman" rows="5" readonly style="background-color: white; border: none; resize: none;"><?php echo $pecah['pengalaman']; ?></textarea>
                </td>
            </tr>

            <tr>
                <th>Status Permohonan :</th>
                <td><?php echo $pecah['status']; ?></td>
            </tr>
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