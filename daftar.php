<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DPPKBPM Kota Banjarmasin</title>
    <link rel="shortcut icon" href="../images/logo-bjm.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheets -->
    <link href="dark/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="dark/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Bootstrap and Custom Styles -->
    <link href="dark/css/bootstrap.min.css" rel="stylesheet">
    <link href="dark/css/style.css" rel="stylesheet">

    <style>
        body {
            background-image: url('images/login.png');
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">

        <!-- Spinner -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        <!-- Sign In Form -->
        <div class="container-fluid">
            <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                <div class="col-12 col-sm-8 col-md-6 col-lg-5">
                    <div class="bg-secondary rounded p-4 my-4">
                        <h5 class="text-center text-white mb-4">PENDAFTARAN PESERTA MAGANG </h5>

                        <form name="daftar" method="post" action="tambah_akun.php" onsubmit="return validasiForm()" enctype="multipart/form-data">

                            <div class="form-floating mb-3">
                                <!-- <label for="tanggal_permohonan">Tanggal Pengajuan</label> -->
                                <div class="input-group date" id="tanggalPicker" data-target-input="nearest">
                                    <input type="text"
                                        name="tanggal_permohonan"
                                        id="tanggal_permohonan"
                                        class="form-control form-control-md datetimepicker-input"
                                        data-target="#tanggalPicker"
                                        placeholder="Tanggal Pengajuan"
                                        required />
                                    <button class="btn btn-outline-secondary" type="button" data-target="#tanggalPicker" data-toggle="datetimepicker">
                                        <i class="fa fa-calendar"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- <div class="form-floating mb-3">
                                <input type="hidden" class="form-control" name="username" id="username" placeholder="Username" required>
                                <label for="username">Username</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="hidden" class="form-control" name="password" id="password" placeholder="Password" required>
                                <label for="password">Password</label>
                            </div>

                            <script>
                                function generateUsernameWithPrefix() {
                                    const prefix = 'mgn';
                                    const randomNumber = Math.floor(Math.random() * 9000) + 1000; // angka 4 digit: 1000–9999
                                    return `${prefix}${randomNumber}`;
                                }

                                function generateRandomPassword(length) {
                                    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                                    let result = '';
                                    for (let i = 0; i < length; i++) {
                                        result += characters.charAt(Math.floor(Math.random() * characters.length));
                                    }
                                    return result;
                                }

                                document.addEventListener("DOMContentLoaded", function() {
                                    document.getElementById('username').value = generateUsernameWithPrefix(); // contoh: mgn5832
                                    document.getElementById('password').value = generateRandomPassword(10); // contoh: W9xK73pLdQ
                                });
                            </script> -->

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                                <label for="nama">Nama Lengkap</label>
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select" name="jenis_kelamin" id="jenis_kelamin">
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="alamat" id="alamat" placeholder="Alamat" style="height: 150px;"></textarea>
                                <label for="alamat">Alamat</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="telepon" placeholder="Nomor Telepon" required>
                                <label for="telepon">Nomor Telepon</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Email" required>
                                <label for="email">Email</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="instansi" placeholder="Instansi" required>
                                <label for="instansi">Instansi</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="nomor_kode" placeholder="NPM / Nomor Induk">
                                <label for="nomor_kode">NPM / Nomor Induk</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="prodi" placeholder="Program Studi">
                                <label for="prodi">Program Studi</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="jurusan" placeholder="Jurusan">
                                <label for="jurusan">Jurusan</label>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="keterampilan" id="keterampilan" placeholder="Keterampilan" style="height: 150px;"></textarea>
                                <label for="keterampilan">Keterampilan (Ceritakan keterampilan yang Anda miliki)</label>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="pengalaman" id="pengalaman" placeholder="Pengalaman" style="height: 150px;"></textarea>
                                <label for="pengalaman">Pengalaman (Ceritakan pengalaman yang Anda miliki)</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="file" class="form-control" name="surat_magang" id="surat_magang" accept="application/pdf">
                                <label for="surat_magang">Surat Permohonan Magang</label>
                                <small class="text-light">*Format dokumen yang diterima hanya PDF</small>
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select" name="status_peserta" id="status_peserta">
                                    <option value="Siswa">Siswa</option>
                                    <option value="Mahasiswa">Mahasiswa</option>
                                </select>
                                <label for="status_peserta">Status Peserta</label>
                            </div>

                            <input type="submit" name="save" value="Daftar" class="btn btn-primary py-3 w-100 mb-4">

                            <div class="text-center">
                                <a href="index.php" class="btn btn-success py-3 w-100 mb-4 text-white">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="dark/lib/chart/chart.min.js"></script>
    <script src="dark/lib/easing/easing.min.js"></script>
    <script src="dark/lib/waypoints/waypoints.min.js"></script>
    <script src="dark/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="dark/lib/tempusdominus/js/moment.min.js"></script>
    <script src="dark/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="dark/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template JS -->
    <script src="dark/js/main.js"></script>

    <script type="text/javascript">
        $(function() {
            $('#tanggalPicker').datetimepicker({
                format: 'YYYY-MM-DD'
            });
        });
    </script>

</body>

</html>