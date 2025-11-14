<!-- <a href="index.php?page=tambah_permohonan_magang" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Permohonan Magang</a> -->
<!-- <a href="penempatan_magang/cetak_perbulan.php" target="_blank" class="btn btn-primary" name=""><i class="fas fa-print"></i>  Cetak</a> -->

<div class="col-md-12 col-8 align-self-center">
					<form action="index.php?page=laporan_magang_perbulan_siap" method="post">
						<div class="input-group ">
                    		<button type="button" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn">Bulan</button>
                        	
                        <select name="bulan" class="col-md-2" required> 
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                        </select>
							<span>
							&nbsp;<button type="submit" style=" font-weight: bold; background-color:#1685a9; color: #fff;" class="btn"><i class="mdi mdi-24px mdi-printer"></i>Lihat Data</button>
							</span>
              &nbsp;

                <div style=" font-weight: bold; background-color: red; color: #fff;" class="btn">
                            <a href="index.php?page=laporan" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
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
         $ambil=$koneksi->query("SELECT * FROM tb_permohonan_magang, tb_penempatan_magang, tb_pendamping, tb_peserta, tb_bidang where tb_permohonan_magang.id_permohonan = tb_penempatan_magang.id_permohonan AND tb_pendamping.id_pendamping = tb_penempatan_magang.id_pendamping AND tb_peserta.id_peserta = tb_permohonan_magang.id_peserta AND tb_bidang.id_bidang = tb_permohonan_magang.id_bidang");?>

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