<div style="display: flex; align-items: center; justify-content: flex-start; gap: 10px; margin-bottom: 15px;">
    <form action="index.php?page=laporan_absensi_magang_siap" method="post">
        <div class="input-group">
            <button type="button" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>
            <input type="month" class="form-control col-md-6" name="bulan" required>
            <div class="input-group-append">
                <button type="submit" style="font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="fas fa-search"></i> Lihat Data</button>
            </div>
        </div>
    </form>
    <a target="_blank" href="absensi/cetak_semua.php" class="btn" style="font-weight: bold; background-color:#1685a9; color: #fff;">
        <i class="fas fa-print"></i> Cetak Semua Data
    </a>
</div>
<br>
<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Data Absensi Magang</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nomor Induk/NPM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Jurusan</th>
                        <th>Bidang</th>
                        <th>Status Absensi</th>
                        <th>Keterangan</th>

                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = 1; ?>
                    <?php
                    $ambil = $koneksi->query("SELECT * FROM tb_permohonan_magang, tb_absensi, tb_bidang, tb_peserta where tb_permohonan_magang.id_peserta = tb_peserta.id_peserta AND tb_permohonan_magang.id_bidang = tb_bidang.id_bidang AND tb_absensi.id_peserta = tb_peserta.id_peserta ORDER BY tb_absensi.tanggal_absensi ASC"); ?>

                    <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $nomor; ?></td>
                            <td><?php echo tgl_indo($pecah['tanggal_absensi']); ?></td>
                            <td><?php echo $pecah['nomor_kode']; ?></td>
                            <td><?php echo $pecah['nama']; ?></td>
                            <td><?php echo $pecah['prodi']; ?></td>
                            <td><?php echo $pecah['jurusan']; ?></td>
                            <td><?php echo $pecah['nama_bidang']; ?></td>
                            <td>
                                <?php
                                $absensi = $pecah['absensi'];
                                $btnClass = 'btn btn-sm'; // Default kecil

                                if ($absensi == 'Hadir') {
                                    $btnClass .= ' btn-primary';
                                } elseif ($absensi == 'Izin') {
                                    $btnClass .= ' btn-warning';
                                } elseif ($absensi == 'Tanpa Keterangan') {
                                    $btnClass .= ' btn-danger';
                                } else {
                                    $btnClass .= ' btn-secondary'; // fallback jika tidak dikenali
                                }
                                ?>
                                <span class="<?php echo $btnClass; ?>">
                                    <?php echo $absensi; ?>
                                </span>
                            </td>


                            <td><?php echo $pecah['keterangan']; ?></td>

                        </tr>
                        <?php $nomor++; ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>