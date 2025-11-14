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
            background-image: url('../images/login.png');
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
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                    <div class="bg-secondary rounded p-4 p-sm-5 my-4 mx-3">
                        <div style="display: flex; justify-content: center;">
                            <img style="width: 35%;" src="../images/dpp.png" alt="Logo">
                        </div>
                        <br>
                        <div style="display: flex; justify-content: center; text-align: center;">
                            <p style="font-size: 18px;" class="text-white">Dinas Pengendalian Penduduk Keluarga Berencana dan Pemberdayaan Masyarakat</p>
                        </div>
                        <div class="mb-2 mt-2" style="display: flex; justify-content: center; text-align: center;">
                            <a href="" class="">
                                <h5 class="text-white">HALAMAN LOGIN PENDAMPING</h5>
                            </a>
                            <!-- <h3>Login</h3> -->
                        </div>

                        <!-- <?php
                                $current_page = basename($_SERVER['PHP_SELF']);
                                ?>
                        <div class="d-flex justify-content-center gap-3 mb-3">
                            <a href="../peserta/login.php"
                                class="btn <?= $current_page === 'login.php' ? 'btn-primary text-white' : 'btn-outline-light' ?>"
                                id="btnPeserta">
                                Login Peserta
                            </a>
                            <a href="login.php"
                                class="btn <?= $current_page === 'login_admin.php' ? 'btn-primary text-white' : 'btn-light' ?>"
                                id="btnAdmin">
                                Login Admin
                            </a>
                        </div> -->

                        <form name="admin_login" method="post" action="login_cek.php" onsubmit="return validasiForm()">

                            <div class="form-floating mb-3">

                                <input type="text" name="user" class="form-control" name="user" placeholder="Username" required value="<?php echo isset($_GET['user']) ? $_GET['user'] : ''; ?>">

                                <label for="username">Username</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" name="pass" class="form-control" placeholder="Password" id="password" required>

                                <label for="floatingPassword">Password</label>
                            </div>

                            <!-- <button type="submit" class="btn btn-primary py-3 w-100 mb-4">Login</button> -->

                            <input type="submit" name="login" value="Login" class="btn btn-primary py-3 w-100 mb-4">

                            <!-- <p class="text-center mb-0"><a href="lupa_password.php">Lupa Password ?</a></p> -->

                            <!-- <p class="text-center mb-0">Belum Punya Akun? <a href="../daftar_admin.php">Daftar</a></p> -->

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