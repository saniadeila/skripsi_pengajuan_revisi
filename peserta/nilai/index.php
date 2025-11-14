<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Data Penilaian Magang</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <?php
                        $status_peserta = $_SESSION['status_peserta'];
                        if ($status_peserta == 'Siswa') { ?>
                            <th>Nomor Induk</th>
                        <?php } ?>
                        <?php
                        $status_peserta = $_SESSION['status_peserta'];
                        if ($status_peserta == 'Mahasiswa') { ?>
                            <th>NPM</th>
                        <?php } ?>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Jurusan</th>
                        <th>Bidang</th>
                        <th>Pendamping</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Nilai Total</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = 1; ?>
                    <?php
                    $id_peserta = $_SESSION['id_peserta'];
                    // Kueri yang dioptimalkan menggunakan JOIN untuk mengambil semua data yang diperlukan
                    $ambil = $koneksi->query("
                        SELECT 
                            tn.*, 
                            tp.*, 
                            tpm.*, 
                            tppm.*, 
                            tpd.*, 
                            tb.*
                        FROM tb_nilai tn
                        JOIN tb_peserta tp ON tn.id_peserta = tp.id_peserta
                        JOIN tb_permohonan_magang tpm ON tp.id_peserta = tpm.id_peserta
                        JOIN tb_penempatan_magang tppm ON tpm.id_permohonan = tppm.id_permohonan
                        JOIN tb_pendamping tpd ON tppm.id_pendamping = tpd.id_pendamping
                        JOIN tb_bidang tb ON tpm.id_bidang = tb.id_bidang
                        WHERE tn.id_peserta = '$id_peserta'
                    ");
                    ?>
                    <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $nomor; ?></td>
                            <td><?php echo $pecah['nomor_kode']; ?></td>
                            <td><?php echo $pecah['nama']; ?></td>
                            <td><?php echo $pecah['prodi']; ?></td>
                            <td><?php echo $pecah['jurusan']; ?></td>
                            <td><?php echo $pecah['nama_bidang']; ?></td>
                            <td><?php echo $pecah['nama_pendamping']; ?></td>
                            <td><?php echo tgl_indo($pecah['tanggal_mulai']); ?></td>
                            <td><?php echo tgl_indo($pecah['tanggal_selesai']); ?></td>
                            <!-- Menghitung nilai total dari 10 kriteria -->
                            <td>
                                <?php
                                $nilai_total = 0;
                                $nilai_total += $pecah['sikap_sopansantun'];
                                $nilai_total += $pecah['kedisiplinan'];
                                $nilai_total += $pecah['kesungguhan'];
                                $nilai_total += $pecah['kemampuan_bekerja_sendiri'];
                                $nilai_total += $pecah['kemampuan_bekerja_sama'];
                                $nilai_total += $pecah['ketelitian'];
                                $nilai_total += $pecah['kemampuan_mengemukakan_pendapat'];
                                $nilai_total += $pecah['kemampuan_menyerap_hal_baru'];
                                $nilai_total += $pecah['inisiatif_kreativitas'];
                                $nilai_total += $pecah['kepuasan_pemberi_kerja'];
                                echo round($nilai_total / 10, 2); // Nilai rata-rata dari 10 kriteria
                                ?>
                            </td>
                            <td><?php echo $pecah['keterangan']; ?></td>
                            <td>
                                <button class="btn btn-info btn-sm" onclick="showDetail(
                                    '<?php echo tgl_indo($pecah['tanggal_nilai']); ?>',
                                    '<?php echo $pecah['sikap_sopansantun']; ?>',
                                    '<?php echo $pecah['kedisiplinan']; ?>',
                                    '<?php echo $pecah['kesungguhan']; ?>',
                                    '<?php echo $pecah['kemampuan_bekerja_sendiri']; ?>',
                                    '<?php echo $pecah['kemampuan_bekerja_sama']; ?>',
                                    '<?php echo $pecah['ketelitian']; ?>',
                                    '<?php echo $pecah['kemampuan_mengemukakan_pendapat']; ?>',
                                    '<?php echo $pecah['kemampuan_menyerap_hal_baru']; ?>',
                                    '<?php echo $pecah['inisiatif_kreativitas']; ?>',
                                    '<?php echo $pecah['kepuasan_pemberi_kerja']; ?>',
                                    `<?php echo htmlspecialchars($pecah['keterangan'], ENT_QUOTES); ?>`
                                )">Lihat Rincian</button>
                                <a target="_blank" class="btn btn-primary btn-sm" href="nilai/sertifikat.php?&id=<?php echo $pecah['id_nilai'] ?>">Lihat Sertifikat</a>
                            </td>
                        </tr>
                        <?php $nomor++; ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Rincian Nilai -->
<div id="detailNilaiModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
      background: rgba(0, 0, 0, 0.8); z-index:1050; overflow:auto; padding-top:50px; font-family: 'Arial', sans-serif;">
    <div style="margin: auto; background: #fff; padding: 20px; border-radius: 8px; width: 90%; max-width: 600px; position:relative;
              box-shadow: 0px 4px 15px rgba(0,0,0,0.5);">
        <span onclick="closeDetail()" style="position:absolute; top:10px; right:15px; font-size:24px; cursor:pointer;">&times;</span>
        <h4 style="margin-bottom: 20px; text-align: center;">Rincian Nilai Penilaian</h4>
        <p><strong>Tanggal Penilaian:</strong> <span id="detailTanggal"></span></p>
        <table class="table table-striped table-bordered">
            <tbody>
                <tr><td>Sikap & Sopan Santun</td><td id="detailSikap"></td></tr>
                <tr><td>Kedisiplinan</td><td id="detailKedisiplinan"></td></tr>
                <tr><td>Kesungguhan</td><td id="detailKesungguhan"></td></tr>
                <tr><td>Kemampuan Bekerja Sendiri</td><td id="detailMandiri"></td></tr>
                <tr><td>Kemampuan Bekerja Sama</td><td id="detailKerjaSama"></td></tr>
                <tr><td>Ketelitian</td><td id="detailKetelitian"></td></tr>
                <tr><td>Kemampuan Mengemukakan Pendapat</td><td id="detailPendapat"></td></tr>
                <tr><td>Kemampuan Menyerap Hal Baru</td><td id="detailMenyerap"></td></tr>
                <tr><td>Inisiatif & Kreativitas</td><td id="detailInisiatif"></td></tr>
                <tr><td>Kepuasan Pemberi Kerja</td><td id="detailKepuasan"></td></tr>
            </tbody>
        </table>
        <!-- <p><strong>Keterangan:</strong> <span id="detailKeterangan"></span></p> -->
    </div>
</div>

<script>
    function showDetail(tanggal, sikap, kedisiplinan, kesungguhan, mandiri, kerjaSama, ketelitian, pendapat, menyerap, inisiatif, kepuasan, keterangan) {
        document.getElementById('detailTanggal').innerText = tanggal;
        document.getElementById('detailSikap').innerText = sikap;
        document.getElementById('detailKedisiplinan').innerText = kedisiplinan;
        document.getElementById('detailKesungguhan').innerText = kesungguhan;
        document.getElementById('detailMandiri').innerText = mandiri;
        document.getElementById('detailKerjaSama').innerText = kerjaSama;
        document.getElementById('detailKetelitian').innerText = ketelitian;
        document.getElementById('detailPendapat').innerText = pendapat;
        document.getElementById('detailMenyerap').innerText = menyerap;
        document.getElementById('detailInisiatif').innerText = inisiatif;
        document.getElementById('detailKepuasan').innerText = kepuasan;
        // document.getElementById('detailKeterangan').innerText = keterangan;
        document.getElementById('detailNilaiModal').style.display = 'block';
    }

    function closeDetail() {
        document.getElementById('detailNilaiModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('detailNilaiModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>
