<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Data Bidang</title>
</head>

<body>

  <a href="index.php?page=tambah_bidang" class="btn btn-primary">
    <i class="fas fa-plus"></i> Tambah Data Bidang
  </a>
  <br><br>

  <div class="card shadow mb-4">
    <div class="card-header py-3" style="background-color: #ff8f8f;">
      <h6 class="m-0 font-weight-bold" style="color:black;">Data Bidang</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Bidang</th>
              <th>Nama Bidang</th>
              <th>Kepala Bidang</th>
              <th>Kuota Magang</th>
              <th>Kualifikasi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $nomor = 1; ?>
            <?php $ambil = $koneksi->query("SELECT * FROM tb_bidang"); ?>
            <?php while ($pecah = $ambil->fetch_assoc()) { ?>
              <tr>
                <td><?php echo $nomor; ?></td>
                <td><?php echo $pecah['kd_bidang']; ?></td>
                <td><?php echo $pecah['nama_bidang']; ?></td>
                <td><?php echo $pecah['kabid']; ?></td>
                <td><?php echo $pecah['kuota']; ?></td>
                <td><?php echo $pecah['kualifikasi']; ?></td>
                <td>
                  <a href="index.php?page=detail_bidang&id=<?php echo $pecah['id_bidang'] ?>" class="btn btn-primary">
                    <i class="fas fa-eye"></i>
                  </a>
                  <a href="index.php?page=ubah_bidang&id=<?php echo $pecah['id_bidang'] ?>" class="btn btn-warning">
                    <i class="fas fa-pen"></i>
                  </a>
                  <a href="index.php?page=hapus_bidang&id=<?php echo $pecah['id_bidang'] ?>" class="btn-danger btn">
                    <i class="fas fa-trash"></i>
                  </a>
                </td>
              </tr>
              <?php $nomor++; ?>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>

</html>