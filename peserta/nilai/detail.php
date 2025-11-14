<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold" style="color:black;">Detail Data Penilaian Peserta Magang</h6>
    </div>

    <div class="card-body">
        <?php
        // Mengambil data penilaian dan peserta berdasarkan ID yang diberikan
        $ambil = $koneksi->query("
            SELECT tb_nilai.*, tb_peserta.*
            FROM tb_nilai 
            JOIN tb_peserta ON tb_nilai.id_peserta = tb_peserta.id_peserta 
            WHERE id_nilai = '$_GET[id]'
        ");
        $pecah = $ambil->fetch_assoc();
        ?>

        <h5 class="mb-3">Informasi Peserta</h5>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <strong>Nama Peserta:</strong>
                <p><?php echo $pecah['nama']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Tanggal Penilaian:</strong>
                <p><?php echo tgl_indo($pecah['tanggal_nilai']); ?></p>
            </div>
        </div>

        <h5 class="mb-3 mt-4">Nilai Kriteria</h5>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <strong>Sikap & Sopan Santun:</strong>
                <p><?php echo $pecah['sikap_sopansantun']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Kedisiplinan:</strong>
                <p><?php echo $pecah['kedisiplinan']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Kesungguhan:</strong>
                <p><?php echo $pecah['kesungguhan']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Kemampuan Bekerja Sendiri:</strong>
                <p><?php echo $pecah['kemampuan_bekerja_sendiri']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Kemampuan Bekerja Sama:</strong>
                <p><?php echo $pecah['kemampuan_bekerja_sama']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Ketelitian:</strong>
                <p><?php echo $pecah['ketelitian']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Kemampuan Mengemukakan Pendapat:</strong>
                <p><?php echo $pecah['kemampuan_mengemukakan_pendapat']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Kemampuan Menyerap Hal Baru:</strong>
                <p><?php echo $pecah['kemampuan_menyerap_hal_baru']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Inisiatif & Kreativitas:</strong>
                <p><?php echo $pecah['inisiatif_kreativitas']; ?></p>
            </div>
            <div class="col-md-6">
                <strong>Kepuasan Pemberi Kerja:</strong>
                <p><?php echo $pecah['kepuasan_pemberi_kerja']; ?></p>
            </div>
        </div>

        <h5 class="mb-3 mt-4">Total Nilai & Keterangan</h5>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <strong>Total Nilai:</strong>
                <p class="font-weight-bold" style="font-size: 1.5rem;"><?php echo $pecah['nilai']; ?></p>
            </div>
            <div class="col-md-12">
                <strong>Keterangan:</strong>
                <p><?php echo $pecah['keterangan']; ?></p>
            </div>
        </div>

        <button onclick="window.history.go(-1); return false;" class="btn btn-warning mt-4">Kembali</button>
    </div>
</div>
