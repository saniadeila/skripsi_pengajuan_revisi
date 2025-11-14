<a href="index.php?page=tambah_nilai" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Penilaian Magang</a>
<br><br>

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
                        <th>Tanggal Nilai</th>
                        <th>Nama Peserta</th>
                        <th>Sikap & Sopan Santun</th>
                        <th>Kedisiplinan</th>
                        <th>Kesungguhan</th>
                        <th>Kemampuan Bekerja Sendiri</th>
                        <th>Kemampuan Bekerja Sama</th>
                        <th>Ketelitian</th>
                        <th>Kemampuan Mengemukakan Pendapat</th>
                        <th>Kemampuan Menyerap Hal Baru</th>
                        <th>Inisiatif & Kreativitas</th>
                        <th>Kepuasan Pemberi Kerja</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nomor = 1;
                    $id_pendamping_login = $_SESSION['id_pendamping'];
                    // Mengambil semua data yang diperlukan dari tabel yang berelasi
                    $ambil = $koneksi->query("SELECT *
                        FROM tb_nilai tn
                        JOIN tb_peserta tp ON tn.id_peserta = tp.id_peserta
                        WHERE tn.id_pendamping = '$id_pendamping_login'");
                    ?>

                    <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $nomor; ?></td>
                            <td><?php echo $pecah['tanggal_nilai']; ?></td>
                            <td><?php echo $pecah['nama']; ?></td>
                            <td><?php echo $pecah['sikap_sopansantun']; ?></td>
                            <td><?php echo $pecah['kedisiplinan']; ?></td>
                            <td><?php echo $pecah['kesungguhan']; ?></td>
                            <td><?php echo $pecah['kemampuan_bekerja_sendiri']; ?></td>
                            <td><?php echo $pecah['kemampuan_bekerja_sama']; ?></td>
                            <td><?php echo $pecah['ketelitian']; ?></td>
                            <td><?php echo $pecah['kemampuan_mengemukakan_pendapat']; ?></td>
                            <td><?php echo $pecah['kemampuan_menyerap_hal_baru']; ?></td>
                            <td><?php echo $pecah['inisiatif_kreativitas']; ?></td>
                            <td><?php echo $pecah['kepuasan_pemberi_kerja']; ?></td>
                            <td><?php echo $pecah['keterangan']; ?></td>
                            <td>
                                <a href="index.php?page=detail_nilai&id=<?php echo $pecah['id_nilai'] ?>" class="btn btn-primary"><i class="fas fa-eye"></i></a>
                                <a href="index.php?page=ubah_nilai&id=<?php echo $pecah['id_nilai'] ?>" class="btn btn-warning"><i class="fas fa-pen"></i></a>
                                <a href="index.php?page=hapus_nilai&id=<?php echo $pecah['id_nilai'] ?>" class="btn-danger btn"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
