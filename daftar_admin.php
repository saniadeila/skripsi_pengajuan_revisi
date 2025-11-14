<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DPPKBPM Kota Banjarmasin</title>
    <link rel="shortcut icon" href="../images/logo-bjm.png" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="dark/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="dark/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="dark/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="dark/css/style.css" rel="stylesheet">

    <style type="text/css">
        body {
            background-image: url('images/login.png');
            background-repeat: no-repeat;
            background-size: cover;
            position: static;

        }
    </style>
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">


        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->




        <!-- Sign In Start -->
        <div class="container-fluid">
            <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                <div class="col-12 col-sm-8 col-md-6 col-lg-5">
                    <div class="bg-secondary rounded p-4 my-4">

                        <div style="display: flex; justify-content: center; text-align: center;">
                            <p style="font-size: 18px;" class="text-primary">PENDAFTARAN AKUN ADMIN BARU</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-3">

                        </div>

                        <form name="daftar" method="post" action="tambah_akun_admin.php" onsubmit="return validasiForm()" enctype="multipart/form-data">

                            <div class="form-floating mb-3">
                                <input type="text" name="username" class="form-control" name="username" placeholder="Username" required>
                                <label for="username">Username</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password" id="password" required>
                                <label for="floatingPassword">Password</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" name="nama" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                                <label for="nama">Nama Lengkap</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="date" name="tanggal_lahir" class="form-control" name="tanggal_lahir" placeholder="Tanggal Lahir" required>
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select" name="jenis_kelamin" id="jenis_kelamin"
                                    aria-label="Floating label select example">
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="alamat" placeholder="Alamat"
                                    id="alamat" style="height: 150px;"></textarea>
                                <label for="alamat">Alamat</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" name="telepon" class="form-control" name="telepon" placeholder="Nomor Telepon" required>
                                <label for="telepon">Nomor Telepon</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" name="email" class="form-control" name="email" placeholder="Email" required>
                                <label for="email">Email</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" name="bidang" class="form-control" name="bidang" placeholder="bidang" required>
                                <label for="bidang">Bidang</label>
                            </div>

                            <input type="submit" name="save" value="Daftar" class="btn btn-primary py-3 w-100 mb-4">


                            <div style="background: blue; color: white; font-size: 11pt; width: 100%; border: none; border-radius: 3px; padding-top: 10px; padding-bottom: 12px;">
                                <a href="index.php" style="display: flex; justify-content: center;  color: white; text-decoration:none;">
                                    Kembali
                                </a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
        <!-- Sign In End -->
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="dark/lib/chart/chart.min.js"></script>
    <script src="dark/lib/easing/easing.min.js"></script>
    <script src="dark/lib/waypoints/waypoints.min.js"></script>
    <script src="dark/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="dark/lib/tempusdominus/js/moment.min.js"></script>
    <script src="dark/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="dark/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="dark/js/main.js"></script>
</body>

</html>