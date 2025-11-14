<?php
// Ambil id peserta dari session
$id_peserta = $_SESSION['id_peserta'];

// Ambil data peserta + permohonan magang terkait
$ambil_data = $koneksi->query("
    SELECT 
        tb_peserta.*, 
        tb_permohonan_magang.prodi, 
        tb_permohonan_magang.jurusan, 
        tb_permohonan_magang.nomor_kode
    FROM 
        tb_peserta 
    JOIN 
        tb_permohonan_magang 
    ON 
        tb_peserta.id_peserta = tb_permohonan_magang.id_peserta 
    WHERE 
        tb_peserta.id_peserta = '$id_peserta'
    LIMIT 1
");
$data = $ambil_data->fetch_assoc();
?>

<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold" style="color:black;">Tambah Data Kritik dan Saran</h6>
    </div>

    <div class="card-body">
        <form method="post">
            <div class="form-group">
                <label>Tanggal Penyampaian</label>
                <input type="date" class="form-control" name="tanggal_kritik" required>
            </div>

            <input type="hidden" name="id_peserta" value="<?php echo $data['id_peserta']; ?>">

            <?php
            $status_peserta = $data['status_peserta'];
            if ($status_peserta == 'Siswa') { ?>
                <div class="form-group">
                    <label>Nomor Induk (NIS)</label>
                    <input type="text" class="form-control" name="nomor_kode" value="<?php echo $data['nomor_kode']; ?>" readonly>
                </div>
            <?php } elseif ($status_peserta == 'Mahasiswa') { ?>
                <div class="form-group">
                    <label>NPM</label>
                    <input type="text" class="form-control" name="nomor_kode" value="<?php echo $data['nomor_kode']; ?>" readonly>
                </div>
            <?php } ?>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control" name="nama" value="<?php echo $data['nama']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Program Studi</label>
                <input type="text" class="form-control" name="prodi" value="<?php echo $data['prodi']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" class="form-control" name="jurusan" value="<?php echo $data['jurusan']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Isi Kritik / Saran</label>
                <textarea class="form-control" name="isi_kritik" rows="5" required></textarea>
            </div>

            <button class="btn btn-primary" name="save">Simpan</button>
            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
        </form>
    </div>
</div>

<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<?php
if (isset($_POST['save'])) {
    $tanggal_kritik = $_POST['tanggal_kritik'];
    $id_peserta = $_POST['id_peserta'];
    $isi_kritik = $_POST['isi_kritik'];

    $koneksi->query("INSERT INTO tb_kritik (tanggal_kritik, id_peserta, isi_kritik) VALUES ('$tanggal_kritik', '$id_peserta', '$isi_kritik')");

    echo "<script>
		Swal.fire({
			icon: 'success',
			title: 'Berhasil!',
			text: 'Data berhasil disimpan.',
			confirmButtonText: 'OK'
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = 'index.php?page=kritik';
			}
		});
	</script>";
}
?>