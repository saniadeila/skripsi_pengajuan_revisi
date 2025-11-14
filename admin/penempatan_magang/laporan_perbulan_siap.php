<!-- <a href="index.php?page=tambah_permohonan_magang" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Permohonan Magang</a> -->
<!-- <a href="penempatan_magang/cetak_perbulan.php" target="_blank" class="btn btn-primary" name=""><i class="fas fa-print"></i>  Cetak</a> -->


<?php
function betul($month) {
    // Convert month number to month name
    $months = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];
    
    return isset($months[$month]) ? $months[$month] : 'Bulan tidak valid';
}
?>

<div>
					<form action="penempatan_magang/cetak_perbulan.php" method="post" target="_blank">
						<div class="input-group ">
                    		<button type="button" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>

                        <input type="hidden" class="col-2"  name="bulan" value="<?php echo $_POST['bulan']; ?>" readonly style="background-color: white;">
                        <input type="text" class="col-2" value="<?php echo betul($_POST['bulan']); ?>" readonly style="background-color: white;">
                        	
							<span>
							&nbsp;<button type="submit" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="mdi mdi-24px mdi-printer"></i>Cetak</button>
							&nbsp;

							</span>

              <div style=" font-weight: bold; background-color: red; color: #fff;" class="btn">
                            <a href="index.php?page=laporan_magang_perbulan" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
                                Kembali
                            </a>
                        </div>
						</div>        
					</form>
              

 <br><br>
<div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
        <h6 class="m-0 font-weight-bold " style="color:black;">Data Peserta Magang</h6>
    </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Nomor Induk/NPM</th>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Program Studi</th>
            <th>Jurusan</th>
            <th>Bidang</th>
            <th>Pendamping</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Status Magang</th>

          </tr>
        </thead>
        <tbody>
          <?php $nomor=1; ?>
          <?php 
         $bulan = $_POST['bulan'];
         $ambil=$koneksi->query("SELECT * FROM tb_permohonan_magang, tb_penempatan_magang, tb_pendamping, tb_peserta, tb_bidang where tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_pendamping.id_pendamping = tb_penempatan_magang.id_pendamping AND tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_bidang.id_bidang = tb_permohonan_magang.id_bidang AND MONTH(tb_penempatan_magang.tanggal_mulai) = '$bulan'");?>

          <?php while($pecah = $ambil->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $nomor; ?></td>
            
            <td><?php echo $pecah['nomor_kode']; ?></td>
            <td><?php echo $pecah['nama']; ?></td>
            <td><?php echo $pecah['telepon']; ?></td>
            <td><?php echo $pecah['prodi']; ?></td>
            <td><?php echo $pecah['jurusan']; ?></td>
            <td><?php echo $pecah['nama_bidang']; ?></td>
            <td><?php echo $pecah['nama_pendamping']; ?></td>
            <td><?php echo tgl_indo($pecah['tanggal_mulai']); ?></td>
            <td><?php echo tgl_indo($pecah['tanggal_selesai']); ?></td>
            <td><?php echo $pecah['status_magang']; ?></td>

          </tr>
            <?php $nomor++; ?>
            <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>