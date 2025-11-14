<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DPPKBPM Kota Banjarmasin</title>
    <link rel="shortcut icon" href="../images/logo-bjm.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts dan Icon -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Roboto&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link href="dark/css/bootstrap.min.css" rel="stylesheet">
    <link href="dark/css/style.css" rel="stylesheet">

    <style>
        body {
            background-image: url('../images/login.png');
            background-size: cover;
        }
    </style>
</head>

<body>
    <div class="container d-flex align-items-center justify-content-center" style="height: 100vh;">
        <div class="col-md-5 bg-secondary p-4 rounded">
            <!-- <div class="text-center">
                <img src="../images/dpp.png" alt="Logo" width="80">
                
                <h5 class="text-white mt-3">LUPA PASSWORD ADMIN</h5>
            </div> -->
            <div style="display: flex; justify-content: center;">
                <img style="width: 35%;" src="../images/dpp.png" alt="Logo">
            </div>
            <br>
            <div style="display: flex; justify-content: center; text-align: center;">
                <p style="font-size: 18px;" class="text-white">Dinas Pengendalian Penduduk Keluarga Berencana dan Pemberdayaan Masyarakat</p>
            </div>
            <div class="mb-2 mt-2" style="display: flex; justify-content: center; text-align: center;">
                <a href="" class="">
                    <h5 class="text-white">LUPA PASSWORD PESERTA</h5>
                </a>
                <!-- <h3>Login</h3> -->
            </div>
            <form action="lupa_password_cek.php" method="post" class="mt-4">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="user" placeholder="Username" required>
                    <label for="user">Username</label>
                </div>
                <input type="submit" name="login" value="KIRIM" class="btn btn-primary  w-100">

                <br>
                <br>
                <div class="text-center">
                    <button type="button" class="btn btn-success w-100 mb-4 text-white" onclick="history.back();">
                        Kembali
                    </button>
                </div>

            </form>
        </div>
    </div>
</body>

</html>