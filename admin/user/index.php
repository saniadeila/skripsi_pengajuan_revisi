<div class="card shadow mb-4">
  <div class="card-header py-3" style="background-color: #ff8f8f;">
    <h6 class="m-0 font-weight-bold " style="color:black;">Data User</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Instansi</th>
            <th>Status Peserta</th>

            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $nomor = 1; ?>
          <?php $ambil = $koneksi->query("SELECT * FROM tb_peserta"); ?>
          <?php while ($pecah = $ambil->fetch_assoc()) { ?>
            <tr>
              <td><?php echo $nomor; ?></td>
              <td><?php echo $pecah['nama']; ?></td>
              <td><?php echo $pecah['jenis_kelamin']; ?></td>
              <td><?php echo $pecah['telepon']; ?></td>
              <td><?php echo $pecah['email']; ?></td>
              <td><?php echo $pecah['alamat']; ?></td>
              <td><?php echo $pecah['instansi']; ?></td>
              <td><?php echo $pecah['status_peserta']; ?></td>
              <td>

                <a href="index.php?page=detail_user&id=<?php echo $pecah['id_peserta'] ?>" class="btn btn-primary"><i class="fas fa-eye"></i></a>

                <!-- <a href="index.php?page=ubah_user&id=<?php echo $pecah['id_peserta'] ?>" class="btn btn-warning"><i class="fas fa-pen"></i></a> -->

                <a href="index.php?page=hapus_user&id=<?php echo $pecah['id_peserta'] ?>" class="btn-danger btn"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
            <?php $nomor++; ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>