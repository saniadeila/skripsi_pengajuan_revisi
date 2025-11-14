<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<?php
// Pastikan $koneksi sudah didefinisikan dari file koneksi.php Anda

// Logika untuk menyimpan data ke database
if (isset($_POST['save'])) {
    // Ambil data dari form
    $tanggal_nilai = $_POST['tanggal_nilai'];
    $id_peserta = $_POST['id_peserta'];
    $keterangan = $_POST['keterangan'];

    // Ambil nilai dari 10 kriteria penilaian
    $nilai_sikap = $_POST['sikap_sopansantun'];
    $nilai_kedisiplinan = $_POST['kedisiplinan'];
    $nilai_kesungguhan = $_POST['kesungguhan'];
    $nilai_bekerja_sendiri = $_POST['kemampuan_bekerja_sendiri'];
    $nilai_bekerja_sama = $_POST['kemampuan_bekerja_sama'];
    $nilai_ketelitian = $_POST['ketelitian'];
    $nilai_mengemukakan_pendapat = $_POST['kemampuan_mengemukakan_pendapat'];
    $nilai_menyerap_hal_baru = $_POST['kemampuan_menyerap_hal_baru'];
    $nilai_inisiatif_kreativitas = $_POST['inisiatif_kreativitas'];
    $nilai_kepuasan = $_POST['kepuasan_pemberi_kerja'];

    $id_pendamping_login = $_SESSION['id_pendamping'];

    // Kueri INSERT yang diperbarui untuk mencocokkan struktur tabel baru
    $koneksi->query("INSERT INTO tb_nilai (
        tanggal_nilai,
        id_peserta,
        sikap_sopansantun,
        kedisiplinan,
        kesungguhan,
        kemampuan_bekerja_sendiri,
        kemampuan_bekerja_sama,
        ketelitian,
        kemampuan_mengemukakan_pendapat,
        kemampuan_menyerap_hal_baru,
        inisiatif_kreativitas,
        kepuasan_pemberi_kerja,
        keterangan,
        id_pendamping
    ) VALUES (
        '$tanggal_nilai',
        '$id_peserta',
        '$nilai_sikap',
        '$nilai_kedisiplinan',
        '$nilai_kesungguhan',
        '$nilai_bekerja_sendiri',
        '$nilai_bekerja_sama',
        '$nilai_ketelitian',
        '$nilai_mengemukakan_pendapat',
        '$nilai_menyerap_hal_baru',
        '$nilai_inisiatif_kreativitas',
        '$nilai_kepuasan',
        '$keterangan',
        '$id_pendamping_login'
    )");

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil disimpan.',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'index.php?page=nilai';
            }
        });
    </script>";
}
?>

<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Tambah Data Penilaian Peserta Magang</h6>
    </div>

    <div class="card-body">
        <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Tanggal Penilaian</label>
                <input type="date" class="form-control" name="tanggal_nilai" id="tanggal_nilai" required>
            </div>

            <div class="form-group">
                <label>Data Peserta Magang</label>
                <select class="form-control" name="id_peserta" id="id_peserta" required>
                    <option value="">--Pilih Peserta Magang--</option>
                    <?php
                    $id_pendamping_login = $_SESSION['id_pendamping'];
                    $query_peserta = "
                        SELECT
                            tp.id_peserta,
                            tp.nama,
                            tp.instansi
                        FROM
                            tb_peserta tp
                        JOIN
                            tb_permohonan_magang tpm ON tp.id_peserta = tpm.id_peserta
                        JOIN
                            tb_penempatan_magang tppm ON tpm.id_permohonan = tppm.id_permohonan
                        WHERE
                            tppm.status_magang = ?
                        AND
                            tppm.id_pendamping = '$id_pendamping_login'
                        AND
                            NOT EXISTS (
                                SELECT 1
                                FROM tb_nilai tn
                                WHERE tn.id_peserta = tp.id_peserta
                            )
                        ORDER BY
                            tp.nama ASC;
                    ";
                    $stmt_peserta = $koneksi->prepare($query_peserta);

                    if ($stmt_peserta === false) {
                        error_log("Error preparing peserta magang query: " . $koneksi->error);
                        echo "<option value=''>Error: Gagal memuat data peserta</option>";
                    } else {
                        $status_magang_selesai = 'Magang Selesai';
                        $stmt_peserta->bind_param("s", $status_magang_selesai);
                        $stmt_peserta->execute();
                        $result_peserta = $stmt_peserta->get_result();

                        while ($setiap2 = $result_peserta->fetch_assoc()) {
                    ?>
                            <option value="<?php echo htmlspecialchars($setiap2["id_peserta"]); ?>">
                                Nama Peserta: <?php echo htmlspecialchars($setiap2["nama"]); ?> - Instansi: <?php echo htmlspecialchars($setiap2["instansi"]); ?>
                            </option>
                    <?php
                        }
                        $stmt_peserta->close();
                    }
                    ?>
                </select>
            </div>

            <!-- Bagian ini diubah untuk memasukkan 10 kriteria penilaian -->
            <hr>
            <h6>Nilai Peserta Magang</h6>
            <div class="form-group">
                <label>1. Sikap / Sopan Santun</label>
                <input type="number" class="form-control" name="sikap_sopansantun" id="sikap_sopansantun" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>2. Kedisiplinan</label>
                <input type="number" class="form-control" name="kedisiplinan" id="kedisiplinan" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>3. Kesungguhan</label>
                <input type="number" class="form-control" name="kesungguhan" id="kesungguhan" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>4. Kemampuan Bekerja Sendiri</label>
                <input type="number" class="form-control" name="kemampuan_bekerja_sendiri" id="kemampuan_bekerja_sendiri" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>5. Kemampuan Bekerja Sama</label>
                <input type="number" class="form-control" name="kemampuan_bekerja_sama" id="kemampuan_bekerja_sama" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>6. Ketelitian</label>
                <input type="number" class="form-control" name="ketelitian" id="ketelitian" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>7. Kemampuan Mengemukakan Pendapat</label>
                <input type="number" class="form-control" name="kemampuan_mengemukakan_pendapat" id="kemampuan_mengemukakan_pendapat" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>8. Kemampuan Menyerap Hal Baru</label>
                <input type="number" class="form-control" name="kemampuan_menyerap_hal_baru" id="kemampuan_menyerap_hal_baru" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>9. Inisiatif dan Kreativitas</label>
                <input type="number" class="form-control" name="inisiatif_kreativitas" id="inisiatif_kreativitas" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label>10. Kepuasan Pemberi Kerja Praktek</label>
                <input type="number" class="form-control" name="kepuasan_pemberi_kerja" id="kepuasan_pemberi_kerja" min="0" max="100" required>
            </div>
            <!-- Akhir dari bagian yang diubah -->

            <div class="form-group">
                <label>Keterangan Penilaian</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="5"></textarea>
            </div>

            <button class="btn btn-primary" name="save">Simpan</button>
            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
        </form>
    </div>

    <script>
        // Fungsi untuk validasi form
        function validateForm() {
            var tanggal_nilai = document.getElementById('tanggal_nilai').value;
            var id_peserta = document.getElementById('id_peserta').value;
            var keterangan = document.getElementById('keterangan').value;

            // Kumpulan ID input nilai baru
            const nilaiInputs = [
                'sikap_sopansantun',
                'kedisiplinan',
                'kesungguhan',
                'kemampuan_bekerja_sendiri',
                'kemampuan_bekerja_sama',
                'ketelitian',
                'kemampuan_mengemukakan_pendapat',
                'kemampuan_menyerap_hal_baru',
                'inisiatif_kreativitas',
                'kepuasan_pemberi_kerja'
            ];

            // Validasi field utama
            if (tanggal_nilai == "") {
                alert("Tanggal penilaian tidak boleh kosong.");
                return false;
            }
            if (id_peserta == "") {
                alert("Peserta magang tidak boleh kosong.");
                return false;
            }

            // Validasi semua input nilai
            for (const id of nilaiInputs) {
                const inputElement = document.getElementById(id);
                if (inputElement.value.trim() === "" || inputElement.value < 0 || inputElement.value > 100) {
                    alert(`Nilai untuk ${id.replace(/_/g, ' ')} tidak valid. Silakan isi dengan angka antara 0-100.`);
                    inputElement.focus();
                    return false;
                }
            }
            
            // Validasi keterangan
            if (keterangan.trim() == "") {
                alert("Keterangan penilaian tidak boleh kosong.");
                return false;
            }

            return true; // Jika semua validasi lolos, form dapat disubmit
        }
    </script>
</div>
