<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Magang DPPKBPM</title>
    <link rel="shortcut icon" href="https://placehold.co/16x16/000000/FFFFFF?text=Logo" />
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;600&display=swap');
        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background-color: #f7fafc;
        }
    </style>
</head>
<body class="is-boxed has-animations">
    <div class="body-wrap min-h-screen flex flex-col items-center">
        <!-- Header Section -->
        <header class="w-full py-4 bg-white shadow-sm sticky top-0 z-50">
            <div class="container mx-auto px-4 flex justify-between items-center">
                <div class="brand flex items-center space-x-2">
                    <h1 class="text-2xl font-bold text-gray-900">
                        <a href="index.php">
                            <!-- Using a placeholder for the logo -->
                            <img class="inline-block h-8 w-8 rounded-full" src="https://placehold.co/32x32/142952/FFFFFF?text=DP" alt="Logo">
                            DPPKBPM Kota Banjarmasin
                        </a>
                    </h1>
                </div>
            </div>
        </header>

        <main class="flex-grow w-full">
            <section class="hero py-16">
                <div class="container mx-auto px-4 text-center">
                    <div class="hero-inner max-w-4xl mx-auto">
                        <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-4 animate-fade-in-down">
                            Informasi Bidang Magang
                        </h1>
                        <p class="text-lg lg:text-xl text-gray-600 mb-8 animate-fade-in-up">
                            Informasi mengenai kuota dan kualifikasi yang dibutuhkan untuk setiap bidang di DPPKBPM.
                        </p>

                        <!-- Prosedur Penerimaan Magang -->
                        <div class="mb-12 p-6 bg-white rounded-xl shadow-lg border border-gray-200">
                            <h2 class="text-2xl font-bold text-gray-800 mb-4">Prosedur Penerimaan Peserta Magang</h2>
                            <ol class="list-decimal list-inside text-left text-gray-700 space-y-2">
                                <li><strong>Pengajuan Surat Permohonan:</strong> Calon peserta magang mengajukan surat permohonan resmi yang ditujukan kepada Kepala Dinas DPPKBPM Kota Banjarmasin.</li>
                                <li><strong>Pengecekan dan Verifikasi:</strong> Pihak dinas akan melakukan pengecekan kelengkapan berkas dan memverifikasi data calon peserta magang.</li>
                                <li><strong>Pengumuman Hasil Seleksi:</strong> Hasil seleksi akan diumumkan melalui surat balasan atau pemberitahuan resmi dari pihak dinas.</li>
                                <li><strong>Pelaksanaan Magang:</strong> Peserta yang diterima akan melaksanakan program magang sesuai dengan bidang yang telah disetujui.</li>
                            </ol>
                        </div>
                        
                        <!-- Internship Fields Section (Dynamic Data) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in-up">
                            <?php
                                $ambil = $koneksi->query("SELECT * FROM tb_bidang"); 
                                if ($ambil->num_rows > 0) {
                                    while ($pecah = $ambil->fetch_assoc()) { 
                            ?>
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 transform transition duration-300 hover:scale-105">
                                <h2 class="text-xl font-bold text-indigo-700 mb-2"><?php echo $pecah['nama_bidang']; ?></h2>
                                <p class="text-gray-700 text-sm mb-2">Kuota: <span class="font-semibold"><?php echo $pecah['kuota']; ?></span></p>
                                <p class="text-gray-500 text-sm">
                                    Kualifikasi: <?php echo $pecah['kualifikasi']; ?>
                                </p>
                            </div>
                            <?php
                                    }
                                } else {
                                    echo '<p class="col-span-full text-center text-gray-500">Tidak ada data bidang magang yang tersedia.</p>';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer Section -->
        <footer class="site-footer w-full py-6 bg-gray-100 mt-auto">
            <div class="container mx-auto px-4 text-center text-sm text-gray-500">
                <div class="footer-copyright">
                    © Sania Deila Puspita - 2110020024
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
