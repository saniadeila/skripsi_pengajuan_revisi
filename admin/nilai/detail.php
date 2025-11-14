<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Detail Data Penilaian Peserta Magang</h6>
    </div>
    <div class="card-body">
        <?php
        $ambil = $koneksi->query("SELECT *,
            (tn.sikap_sopansantun + tn.kedisiplinan + tn.kesungguhan + tn.kemampuan_bekerja_sendiri + tn.kemampuan_bekerja_sama + tn.ketelitian + tn.kemampuan_mengemukakan_pendapat + tn.kemampuan_menyerap_hal_baru + tn.inisiatif_kreativitas + tn.kepuasan_pemberi_kerja) AS total_nilai
            FROM tb_permohonan_magang tpm
            JOIN tb_penempatan_magang tppm ON tpm.id_permohonan = tppm.id_permohonan
            JOIN tb_pendamping tpd ON tpd.id_pendamping = tppm.id_pendamping
            JOIN tb_peserta tp ON tp.id_peserta = tpm.id_peserta
            JOIN tb_bidang tb ON tb.id_bidang = tpm.id_bidang
            JOIN tb_nilai tn ON tn.id_peserta = tp.id_peserta
            WHERE tn.id_nilai ='$_GET[id]'");
        $pecah = $ambil->fetch_assoc();
        ?>

        <form method="post" enctype="multipart/form-data">
            <table class="table table-bordered">
                <?php
                $status_peserta = $pecah['status_peserta'];
                if ($status_peserta == 'Siswa') { ?>
                    <tr>
                        <th scope="row">Nomor Induk:</th>
                        <td><input type="text" class="form-control" name="nomor_kode" value="<?php echo $pecah['nomor_kode']; ?>" readonly style="background-color: white;"></td>
                    </tr>
                <?php } ?>

                <?php
                $status_peserta = $pecah['status_peserta'];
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
                    <th scope="row">Program Studi:</th>
                    <td><input type="text" class="form-control" name="prodi" value="<?php echo $pecah['prodi']; ?>" readonly style="background-color: white;"></td>
                </tr>

                <tr>
                    <th scope="row">Jurusan:</th>
                    <td><input type="text" class="form-control" name="jurusan" value="<?php echo $pecah['jurusan']; ?>" readonly style="background-color: white;"></td>
                </tr>

                <tr>
                    <th scope="row">Bidang Magang:</th>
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

                <tr>
                    <th scope="row">Nama Pendamping:</th>
                    <td><input type="text" class="form-control" name="nama_pendamping" value="<?php echo $pecah['nama_pendamping']; ?>" readonly style="background-color: white;"></td>
                </tr>

                <tr>
                    <th scope="row">Tanggal Mulai:</th>
                    <td><input type="text" class="form-control" name="tanggal_mulai" value="<?php echo tgl_indo($pecah['tanggal_mulai']); ?>" readonly style="background-color: white;"></td>
                </tr>

                <tr>
                    <th scope="row">Tanggal Selesai:</th>
                    <td><input type="text" class="form-control" name="tanggal_selesai" value="<?php echo tgl_indo($pecah['tanggal_selesai']); ?>" readonly style="background-color: white;"></td>
                </tr>
                
                <!-- Menampilkan semua detail penilaian -->
                <tr>
                    <th colspan="2">Rincian Penilaian (Skala 1-100)</th>
                </tr>
                <tr>
                    <th scope="row">Sikap & Sopan Santun:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['sikap_sopansantun']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Kedisiplinan:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['kedisiplinan']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Kesungguhan:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['kesungguhan']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Kemampuan Bekerja Sendiri:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['kemampuan_bekerja_sendiri']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Kemampuan Bekerja Sama:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['kemampuan_bekerja_sama']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Ketelitian:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['ketelitian']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Kemampuan Mengemukakan Pendapat:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['kemampuan_mengemukakan_pendapat']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Kemampuan Menyerap Hal Baru:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['kemampuan_menyerap_hal_baru']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Inisiatif & Kreativitas:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['inisiatif_kreativitas']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Kepuasan Pemberi Kerja:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['kepuasan_pemberi_kerja']; ?>" readonly style="background-color: white;"></td>
                </tr>
                <tr>
                    <th scope="row">Total Nilai:</th>
                    <td><input type="text" class="form-control" value="<?php echo $pecah['total_nilai']; ?>" readonly style="background-color: white;"></td>
                </tr>

                <tr>
                    <th scope="row">Keterangan:</th>
                    <td>
                        <textarea class="form-control" id="ckeditor" name="keterangan" rows="5" readonly style="background-color: white;"><?php echo $pecah['keterangan']; ?></textarea>
                    </td>
                </tr>
            </table>

            <button onclick="window.history.go(-1); return false;" class="btn btn-warning">Kembali</button>
        </form>

    </div>
</div>