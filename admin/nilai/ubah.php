<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold" style="color:black;">Edit Data Penilaian Peserta Magang</h6>
    </div>

    <div class="card-body">

        <?php
        $ambil = $koneksi->query("
            SELECT tb_nilai.*, tb_peserta.*
            FROM tb_nilai 
            JOIN tb_peserta ON tb_nilai.id_peserta = tb_peserta.id_peserta 
            WHERE id_nilai = '$_GET[id]'
        ");
        $pecah = $ambil->fetch_assoc();
        ?>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tanggal Penilaian</label>
                <input type="date" class="form-control" name="tanggal_nilai" value="<?php echo $pecah['tanggal_nilai']; ?>">
            </div>

            <div class="form-group">
                <label>Data Peserta Magang</label>
                <select class="form-control" name="id_peserta">
                    <option value="">--Data Peserta Magang--</option>
                    <?php
                    $ambil2 = $koneksi->query("
                        SELECT * FROM tb_peserta 
                        JOIN tb_permohonan_magang ON tb_peserta.id_peserta = tb_permohonan_magang.id_peserta 
                        JOIN tb_penempatan_magang ON tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan 
                        WHERE tb_penempatan_magang.status_magang = 'Magang Selesai'
                    ");
                    while ($value = $ambil2->fetch_assoc()):
                        $selected = ($pecah['id_peserta'] == $value['id_peserta']) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $value['id_peserta']; ?>" <?php echo $selected; ?>>
                            Nama Peserta: <?php echo $value['nama']; ?> - Jurusan: <?php echo $value['jurusan']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <hr>
            <h6>Nilai Kriteria (Skala 1-100)</h6>

            <div class="form-group">
                <label>Sikap & Sopan Santun</label>
                <input type="number" class="form-control" name="sikap_sopansantun" value="<?php echo $pecah['sikap_sopansantun']; ?>">
            </div>
            <div class="form-group">
                <label>Kedisiplinan</label>
                <input type="number" class="form-control" name="kedisiplinan" value="<?php echo $pecah['kedisiplinan']; ?>">
            </div>
            <div class="form-group">
                <label>Kesungguhan</label>
                <input type="number" class="form-control" name="kesungguhan" value="<?php echo $pecah['kesungguhan']; ?>">
            </div>
            <div class="form-group">
                <label>Kemampuan Bekerja Sendiri</label>
                <input type="number" class="form-control" name="kemampuan_bekerja_sendiri" value="<?php echo $pecah['kemampuan_bekerja_sendiri']; ?>">
            </div>
            <div class="form-group">
                <label>Kemampuan Bekerja Sama</label>
                <input type="number" class="form-control" name="kemampuan_bekerja_sama" value="<?php echo $pecah['kemampuan_bekerja_sama']; ?>">
            </div>
            <div class="form-group">
                <label>Ketelitian</label>
                <input type="number" class="form-control" name="ketelitian" value="<?php echo $pecah['ketelitian']; ?>">
            </div>
            <div class="form-group">
                <label>Kemampuan Mengemukakan Pendapat</label>
                <input type="number" class="form-control" name="kemampuan_mengemukakan_pendapat" value="<?php echo $pecah['kemampuan_mengemukakan_pendapat']; ?>">
            </div>
            <div class="form-group">
                <label>Kemampuan Menyerap Hal Baru</label>
                <input type="number" class="form-control" name="kemampuan_menyerap_hal_baru" value="<?php echo $pecah['kemampuan_menyerap_hal_baru']; ?>">
            </div>
            <div class="form-group">
                <label>Inisiatif & Kreativitas</label>
                <input type="number" class="form-control" name="inisiatif_kreativitas" value="<?php echo $pecah['inisiatif_kreativitas']; ?>">
            </div>
            <div class="form-group">
                <label>Kepuasan Pemberi Kerja</label>
                <input type="number" class="form-control" name="kepuasan_pemberi_kerja" value="<?php echo $pecah['kepuasan_pemberi_kerja']; ?>">
            </div>

            <hr>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea class="form-control" id="ckeditor" name="keterangan" rows="5"><?php echo $pecah['keterangan']; ?></textarea>
            </div>

            <button class="btn btn-primary" name="ubah">Simpan</button>
            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
        </form>
    </div>
</div>

<?php
if (isset($_POST['ubah'])) {
    // Menghitung total nilai dari semua kriteria
    $total_nilai = $_POST['sikap_sopansantun'] + $_POST['kedisiplinan'] + $_POST['kesungguhan'] + $_POST['kemampuan_bekerja_sendiri'] + $_POST['kemampuan_bekerja_sama'] + $_POST['ketelitian'] + $_POST['kemampuan_mengemukakan_pendapat'] + $_POST['kemampuan_menyerap_hal_baru'] + $_POST['inisiatif_kreativitas'] + $_POST['kepuasan_pemberi_kerja'];

    $koneksi->query("UPDATE tb_nilai SET 
        tanggal_nilai = '$_POST[tanggal_nilai]', 
        id_peserta = '$_POST[id_peserta]', 
        sikap_sopansantun = '$_POST[sikap_sopansantun]',
        kedisiplinan = '$_POST[kedisiplinan]',
        kesungguhan = '$_POST[kesungguhan]',
        kemampuan_bekerja_sendiri = '$_POST[kemampuan_bekerja_sendiri]',
        kemampuan_bekerja_sama = '$_POST[kemampuan_bekerja_sama]',
        ketelitian = '$_POST[ketelitian]',
        kemampuan_mengemukakan_pendapat = '$_POST[kemampuan_mengemukakan_pendapat]',
        kemampuan_menyerap_hal_baru = '$_POST[kemampuan_menyerap_hal_baru]',
        inisiatif_kreativitas = '$_POST[inisiatif_kreativitas]',
        kepuasan_pemberi_kerja = '$_POST[kepuasan_pemberi_kerja]',
        keterangan = '$_POST[keterangan]' 
        WHERE id_nilai = '$_GET[id]'");

    echo "
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data berhasil diperbaharui.',
        confirmButtonText: 'OK'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'index.php?page=nilai';
        }
    });
</script>";
}
?>
