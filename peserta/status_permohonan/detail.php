<div class="card shadow mb-4">
	<div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Detail Data Permohonan Magang</h6>
    </div>

    <div class="card-body">

		<?php

		$ambil=$koneksi->query("SELECT * FROM tb_permohonan_magang, tb_peserta WHERE tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_permohonan_magang.id_permohonan ='$_GET[id]'");
		$pecah=$ambil->fetch_assoc();

		?>


<form method="post" enctype="multipart/form-data">
    <table class="table table-bordered">
        <tr>
            <th scope="row">Tanggal Pengajuan:</th>
            <td><input type="text" class="form-control" name="tanggal_permohonan" value="<?php echo tgl_indo($pecah['tanggal_permohonan']); ?>" readonly style="background-color: white;"></td>
        </tr>

        <?php 
            $status_peserta = $_SESSION['status_peserta'];
            if ($status_peserta == 'Siswa') { ?>
        <tr>
            <th scope="row">Nomor Induk:</th>
            <td><input type="text" class="form-control" name="nomor_kode" value="<?php echo $pecah['nomor_kode']; ?>" readonly style="background-color: white;"></td>
        </tr>
        <?php } ?>

        <?php 
            $status_peserta = $_SESSION['status_peserta'];
            if ($status_peserta == 'Mahasiswa') { ?>
        <tr>
            <th scope="row">NPM:</th>
            <td><input type="text" class="form-control" name="nomor_kode" value="<?php echo $pecah['nomor_kode']; ?>" readonly style="background-color: white;"></td>
        </tr>
        <?php } ?>

        <tr>
            <th scope="row">Nama:</th>
            <td><input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Telepon:</th>
            <td><input type="text" class="form-control" name="telepon" value="<?php echo $pecah['telepon']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Program Studi:</th>
            <td><input type="text" class="form-control" name="prodi" value="<?php echo $pecah['prodi']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Jurusan:</th>
            <td><input type="text" class="form-control" name="jurusan" value="<?php echo $pecah['jurusan']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <tr>
            <th scope="row">Keterampilan:</th>
            <td><textarea class="form-control" id="ckeditor" name="keterampilan" rows="5" readonly style="background-color: white;"><?php echo $pecah['keterampilan']; ?></textarea></td>
        </tr>

        <tr>
            <th scope="row">Pengalaman:</th>
            <td><textarea class="form-control" id="ckeditor" name="pengalaman" rows="5" readonly style="background-color: white;"><?php echo $pecah['pengalaman']; ?></textarea></td>
        </tr>

        <tr>
            <th scope="row">Status Permohonan:</th>
            <td><input type="text" class="form-control" name="status" value="<?php echo $pecah['status']; ?>" readonly style="background-color: white;"></td>
        </tr>

        <?php 
            if ($pecah["id_bidang"] == "0") { ?>
        <tr>
            <th scope="row">Bidang Tujuan:</th>
            <td><input type="text" class="form-control" name="status" value="Tidak Ada Penempatan" readonly style="background-color: white;"></td>
        </tr>
        <?php } ?>

        <?php 
            if ($pecah["id_bidang"] != "0") { ?>
        <tr>
            <th scope="row">Bidang Tujuan:</th>
            <td>
                <select class="form-control" name="id_bidang" disabled="disabled" style="background-color: white;">
                    <option value="">--Nama Bidang--</option>
                    <?php 
                        $data_bidang = array();

                        $ambil2 = $koneksi->query("SELECT * FROM tb_bidang");
                        while ($tiap2 = $ambil2->fetch_assoc()) {
                            $data_bidang[] = $tiap2;
                        }
                    ?>
                    <?php foreach ($data_bidang as $key => $value): ?>
                        <option value="<?php echo $value["id_bidang"] ?>" <?php if ($pecah["id_bidang"] == $value["id_bidang"]) echo "selected"; ?>>
                            Nama Bidang: <?php echo $value["nama_bidang"]; ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </td>
        </tr>
        <?php } ?>

        <tr>
            <th scope="row">Keterangan:</th>
            <td><textarea class="form-control" id="ckeditor" name="keterangan" rows="5" readonly style="background-color: white;"><?php echo $pecah['keterangan']; ?></textarea></td>
        </tr>
    </table>

    <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
</form>

	</div>
</div>

<?php
if (isset($_POST['ubah'])) 
{
	$koneksi->query("UPDATE tb_pendamping set nama='$_POST[nama]', fasilitas_pendamping='$_POST[fasilitas_pendamping]' WHERE id_pendamping='$_GET[id]'");
	echo "<div class='alert alert-info'>Data Berhasil Diubah</div>";
	echo "<meta http-equiv='refresh' content='1;url=index.php?page=pendamping'>";
}
?>
