<?php
// Ambil id kritik dari parameter URL
$id_kritik = $_GET['id'];

// Ambil data kritik dan peserta terkait
$ambil_data = $koneksi->query("
    SELECT 
        tb_kritik.*, 
        tb_peserta.*, 
        tb_permohonan_magang.prodi, 
        tb_permohonan_magang.jurusan, 
        tb_permohonan_magang.nomor_kode
    FROM 
        tb_kritik
    JOIN 
        tb_peserta ON tb_kritik.id_peserta = tb_peserta.id_peserta
    JOIN 
        tb_permohonan_magang ON tb_peserta.id_peserta = tb_permohonan_magang.id_peserta 
    WHERE 
        tb_kritik.id_kritik = '$id_kritik'
    LIMIT 1
");
$data = $ambil_data->fetch_assoc();
?>

<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold" style="color:black;">Detail Kritik dan Saran</h6>
    </div>

    <div class="card-body">
        <div class="form-group">
            <label>Tanggal Penyampaian</label>
            <input type="date" class="form-control" value="<?php echo $data['tanggal_kritik']; ?>" readonly>
        </div>

        <?php
        $status_peserta = $data['status_peserta'];
        if ($status_peserta == 'Siswa') { ?>
            <div class="form-group">
                <label>Nomor Induk (NIS)</label>
                <input type="text" class="form-control" value="<?php echo $data['nomor_kode']; ?>" readonly>
            </div>
        <?php } elseif ($status_peserta == 'Mahasiswa') { ?>
            <div class="form-group">
                <label>NPM</label>
                <input type="text" class="form-control" value="<?php echo $data['nomor_kode']; ?>" readonly>
            </div>
        <?php } ?>

        <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" value="<?php echo $data['nama']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Program Studi</label>
            <input type="text" class="form-control" value="<?php echo $data['prodi']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" class="form-control" value="<?php echo $data['jurusan']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Isi Kritik / Saran</label>
            <textarea class="form-control" rows="5" readonly><?php echo $data['isi_kritik']; ?></textarea>
        </div>

        <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
    </div>
</div>