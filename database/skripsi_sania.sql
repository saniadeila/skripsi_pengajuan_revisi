-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2025 at 04:46 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `skripsi_sania`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_absensi`
--

CREATE TABLE `tb_absensi` (
  `id_absensi` int(11) NOT NULL,
  `tanggal_absensi` date NOT NULL,
  `id_peserta` int(11) NOT NULL,
  `absensi` text NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_absensi`
--

INSERT INTO `tb_absensi` (`id_absensi`, `tanggal_absensi`, `id_peserta`, `absensi`, `keterangan`) VALUES
(1, '2025-06-02', 3, 'Hadir', ''),
(2, '2025-06-03', 5, 'Hadir', '-'),
(3, '2025-06-03', 6, 'Hadir', ''),
(4, '2025-06-09', 9, 'Hadir', ''),
(5, '2025-06-10', 9, 'Hadir', ''),
(6, '2025-06-11', 9, 'Izin', 'sakit'),
(11, '2025-06-16', 13, 'Hadir', '-'),
(16, '2025-06-17', 13, 'Hadir', '-'),
(17, '2025-05-12', 14, 'Hadir', '-'),
(18, '2025-07-07', 18, 'Hadir', '-'),
(19, '2025-06-30', 19, 'Hadir', '-'),
(23, '2025-06-23', 25, 'Hadir', '-'),
(24, '2025-06-24', 25, 'Hadir', '-'),
(28, '2025-07-01', 19, 'Hadir', '-'),
(30, '2025-05-13', 14, 'Hadir', '-'),
(31, '2025-08-19', 38, 'Hadir', '-'),
(32, '2025-09-29', 38, 'Hadir', '-'),
(33, '2025-09-08', 41, 'Hadir', '-'),
(34, '2025-08-04', 40, 'Hadir', '-');

-- --------------------------------------------------------

--
-- Table structure for table `tb_bidang`
--

CREATE TABLE `tb_bidang` (
  `id_bidang` int(11) NOT NULL,
  `kd_bidang` varchar(100) NOT NULL,
  `nama_bidang` varchar(255) NOT NULL,
  `kabid` varchar(100) NOT NULL,
  `kuota` int(11) NOT NULL,
  `kualifikasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_bidang`
--

INSERT INTO `tb_bidang` (`id_bidang`, `kd_bidang`, `nama_bidang`, `kabid`, `kuota`, `kualifikasi`) VALUES
(4, 'bid-1', 'Bidang Keluarga Sejahtera (KS)', 'Annisaa', 4, '* Memiliki Kemampuan Komunikasi yang Baik \r\n* Disiplin dan Mampu Bekerja Sama Tim\r\n* Jurusan Kesehatan, Psikolog, atau Ilmu Sosial'),
(6, 'bid-2', 'Bidang Keluarga Berencana (KB)', 'Nurbaitii', 3, '*Teliti, Detail, dan Mampu mengolah data\r\n*Memahami dasar program KB dan keehatan reproduksi\r\n*Jurusan Kesehatan, Farmasi, Kebidanan, Keprawatan dan lainnya'),
(11, 'bid-3', 'Pengendalian Penduduk (DalDuk)', 'Helfi', 4, '*Mampu bekerja dengan data lapangan\r\n*Menguasai aplikasi komputer Microsoft Exel/Word\r\n*Mampu mengolah dan menganalisis data'),
(14, 'bid-4', 'pemberdayaan masyarakat (PM)', 'Agung', 8, '*Memiliki kemampun komunikasi dan organisasi\r\n*Mampu bekerja sama tim atau masyarakat\r\n*Kreatif dan inovatif dalam pemberdayaan masyarakat'),
(20, 'bid-5', 'Bidang Keluarga Makmur (KM)', 'Madun', 5, '*Mampu memberikan penddampingan usaha masyarakat\r\n*Memiliki Kemampuan analisis usaha\r\n*Memahami dasar kewirausahaan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kegiatan_magang`
--

CREATE TABLE `tb_kegiatan_magang` (
  `id_kegiatan` int(11) NOT NULL,
  `tanggal_kegiatan` date NOT NULL,
  `id_peserta` int(11) NOT NULL,
  `kegiatan` text NOT NULL,
  `bukti` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_kegiatan_magang`
--

INSERT INTO `tb_kegiatan_magang` (`id_kegiatan`, `tanggal_kegiatan`, `id_peserta`, `kegiatan`, `bukti`) VALUES
(1, '2025-06-02', 3, 'ghahv', 'formulir penilaian.jpg'),
(2, '2025-06-03', 5, 'membua formulir', 'formulir penilaian.jpg'),
(3, '2025-06-03', 6, 'membantu pegwai membuat formulir', 'formulir penilaian.jpg'),
(4, '2025-06-10', 9, 'membuat formulir', 'formulir penilaian.jpg'),
(5, '2025-06-09', 9, 'membantu karyawan membuat sertifikat', 'sertifikat magang.jpg'),
(8, '2025-06-17', 12, 'ghsaghasg', 'konsultasi bimbingan.jpg'),
(9, '2025-06-16', 13, 'membantu pegawai membuat formulir peniaian', 'formulir penilaian.jpg'),
(10, '2025-06-17', 13, 'membantu pegawai membuat sertifikat magang', 'sertifikat magang.jpg'),
(13, '2025-05-12', 14, 'membantu karyawan membuat sertifikat', 'sertifikat magang.jpg'),
(14, '2025-07-07', 18, 'mengikuti kegiatan posyandu ', 'WhatsApp Image 2024-04-25 at 12.35.59.jpeg'),
(18, '2025-06-23', 25, 'mengikuti penyuluhan KB', 'WhatsApp Image 2023-02-08 at 15.17.21.jpeg'),
(19, '2025-06-24', 25, 'mengikuti kegiatan sosialisasi', 'WhatsApp Image 2023-03-30 at 14.57.45 (1).jpeg'),
(22, '2025-06-30', 19, 'mengikuti kegiatan kunjungan', 'kegiatan kunjungan dan konsultasi.jpeg'),
(23, '2025-07-01', 19, 'membantu pegawai melaksanakan kegiatan workshop', 'sekolah ayah dan calon ibu.jpg'),
(25, '2025-05-13', 14, 'mengikuti kegiatan kunjungan dan konsultasi', 'images.jpeg'),
(26, '2025-08-19', 38, 'ikut membantu dalam kegiatan rutin posyandu', 'kegiatan rutin pelaksanaan posyandu.jpeg'),
(27, '2025-09-22', 38, 'mengikuti apel pagi', 'apel pagi.jpeg'),
(29, '2025-09-08', 41, 'mengikuti kunjungan rutin dengan karyawan', 'WhatsApp Image 2023-03-30 at 14.57.45 (1).jpeg'),
(30, '2025-08-04', 40, 'membantu pegawai membuat surat', 'SK PEMBIMBING 2110020024.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kritik`
--

CREATE TABLE `tb_kritik` (
  `id_kritik` int(11) NOT NULL,
  `id_peserta` int(11) DEFAULT NULL,
  `tanggal_kritik` date DEFAULT NULL,
  `isi_kritik` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_kritik`
--

INSERT INTO `tb_kritik` (`id_kritik`, `id_peserta`, `tanggal_kritik`, `isi_kritik`) VALUES
(3, 1, '2025-05-30', 'sip ja tarus'),
(5, 3, '2025-06-02', 'ghbvnjg'),
(6, 5, '2025-07-04', 'fgvnbvfgcvnjgg'),
(7, 6, '2025-07-04', 'pastikan pemagang mendapatkan akses yang cukup seperti fasilitas kerja yaitu meja dan komputer'),
(12, 9, '2025-07-07', 'karyawan kurang ramahh'),
(13, 13, '2025-06-23', 'pegawai dinas kurang ramah'),
(14, 14, '2025-07-01', 'saran saya supaya adanya fasilitas untuk pemagang seperti meja dan komputer'),
(15, 18, '2025-07-15', 'Pelayanan yang diberikan dinas masih kurang optimal'),
(16, 19, '2025-07-10', 'Fasilitas kerja seperti komputer, koneksi internet, atau alat bantu lainnya belum sepenuhnya tersedia bagi peserta magangg.'),
(17, 14, '2025-06-12', 'diharapkan pegawai lebih terbuka dan aktif membimbing mahasiswa'),
(18, 25, '2025-07-14', 'ruang kerja untuk pemagang kadang campur dengaan pegawai  sehingga kurang fokus'),
(19, 25, '2025-08-22', 'beberapa pegawai masih kurang interaktif dengan pemagang'),
(20, 19, '2025-07-30', 'diharapkan pegawai lebih terbuka berbagi pengalaman dengan pemagang'),
(21, 38, '2025-08-26', 'koneksi internet dilingkungan dinas kurang stabil'),
(22, 38, '2025-10-03', 'lingkungan kerja masih terlihat kaku bagi pemagang baru'),
(23, 40, '2025-09-05', 'perlunya kegiatan perkenalan atau orientasi untuk pemagang agar cepat beradaptasi');

-- --------------------------------------------------------

--
-- Table structure for table `tb_nilai`
--

CREATE TABLE `tb_nilai` (
  `id_nilai` int(11) NOT NULL,
  `tanggal_nilai` date NOT NULL,
  `id_peserta` int(11) NOT NULL,
  `sikap_sopansantun` int(3) DEFAULT NULL,
  `kedisiplinan` int(3) DEFAULT NULL,
  `kesungguhan` int(3) DEFAULT NULL,
  `kemampuan_bekerja_sendiri` int(3) DEFAULT NULL,
  `kemampuan_bekerja_sama` int(3) DEFAULT NULL,
  `ketelitian` int(3) DEFAULT NULL,
  `kemampuan_mengemukakan_pendapat` int(3) DEFAULT NULL,
  `kemampuan_menyerap_hal_baru` int(3) DEFAULT NULL,
  `inisiatif_kreativitas` int(3) DEFAULT NULL,
  `kepuasan_pemberi_kerja` int(3) DEFAULT NULL,
  `keterangan` text NOT NULL,
  `id_pendamping` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_nilai`
--

INSERT INTO `tb_nilai` (`id_nilai`, `tanggal_nilai`, `id_peserta`, `sikap_sopansantun`, `kedisiplinan`, `kesungguhan`, `kemampuan_bekerja_sendiri`, `kemampuan_bekerja_sama`, `ketelitian`, `kemampuan_mengemukakan_pendapat`, `kemampuan_menyerap_hal_baru`, `inisiatif_kreativitas`, `kepuasan_pemberi_kerja`, `keterangan`, `id_pendamping`) VALUES
(12, '2025-09-08', 13, 6, 7, 8, 9, 10, 6, 7, 8, 9, 10, 'ya ya ya', 0),
(14, '2025-09-25', 14, 85, 80, 80, 85, 80, 80, 85, 80, 80, 90, 'Baik', 9),
(15, '2025-08-13', 16, 85, 80, 75, 70, 80, 75, 80, 80, 75, 80, 'Baik', 12),
(16, '2025-09-05', 40, 80, 70, 85, 75, 70, 80, 80, 70, 70, 80, 'Baik', 15),
(17, '2025-08-25', 25, 80, 75, 70, 80, 80, 75, 75, 75, 85, 80, 'Baik', 9),
(18, '2025-07-31', 19, 85, 80, 75, 75, 80, 75, 80, 80, 85, 80, 'Baik', 12),
(19, '2025-09-30', 43, 80, 75, 80, 70, 75, 60, 70, 70, 80, 85, '-', 14),
(20, '2025-10-03', 38, 80, 80, 80, 75, 80, 75, 80, 75, 75, 80, '-', 12),
(21, '2025-10-10', 41, 80, 85, 80, 80, 80, 80, 80, 85, 85, 85, '-', 7);

-- --------------------------------------------------------

--
-- Table structure for table `tb_panik`
--

CREATE TABLE `tb_panik` (
  `id` int(11) NOT NULL,
  `id_peserta` varchar(50) DEFAULT NULL,
  `waktu` datetime DEFAULT NULL,
  `lat` double DEFAULT NULL,
  `long` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_panik`
--

INSERT INTO `tb_panik` (`id`, `id_peserta`, `waktu`, `lat`, `long`) VALUES
(12, '13', '2025-06-12 15:52:34', -3.3168684, 114.5901835),
(13, '14', '2025-06-12 17:13:02', -3.3168684, 114.5901835),
(15, '19', '2025-06-16 08:49:43', -3.3168684, 114.5901835),
(16, '25', '2025-06-17 12:20:28', -3.3168684, 114.5901835),
(17, '38', '2025-09-29 06:24:31', -3.4255734, 114.844879),
(18, '41', '2025-09-29 08:09:44', -3.4255734, 114.844879),
(19, '43', '2025-09-29 08:13:00', -3.4255734, 114.844879),
(20, '40', '2025-09-29 08:43:03', -3.287901, 114.5946802),
(21, '38', '2025-10-01 04:15:38', -2.2347776, 113.9081216);

-- --------------------------------------------------------

--
-- Table structure for table `tb_pendamping`
--

CREATE TABLE `tb_pendamping` (
  `id_pendamping` int(11) NOT NULL,
  `nip` varchar(255) NOT NULL,
  `nama_pendamping` varchar(255) NOT NULL,
  `id_bidang` int(11) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `jenis_kelamin` varchar(255) NOT NULL,
  `agama` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_pendamping`
--

INSERT INTO `tb_pendamping` (`id_pendamping`, `nip`, `nama_pendamping`, `id_bidang`, `tempat_lahir`, `tanggal_lahir`, `telepon`, `alamat`, `jenis_kelamin`, `agama`, `jabatan`, `username`, `password`) VALUES
(7, '321', 'Syafa', 4, 'Banjarmasin', '1978-11-06', '081254322121', 'Banjarbaru', 'Perempuan', 'Islam', 'Karyawan', 'syafa', '123'),
(9, '322', 'Nurbaiti', 6, 'Banjarmasin', '1986-11-05', '081254322127', 'Banjarmasin', 'Perempuan', 'Islam', 'Kepala Bidang', 'nurbaiti', '123'),
(12, '323', 'Helfi', 11, 'Martapura', '1987-11-06', '081254322129', 'Martapura', 'Laki-Laki', 'Islam', 'Karyawan', 'helfi', '123'),
(14, '324', 'Ari', 6, 'Banjarbaru', '1987-11-08', '081254322151', 'Banjarbaru', 'Laki-Laki', 'Islam', 'karyawan', 'ari', '123'),
(15, '325', 'Rina Maria', 14, 'Banjarmasin', '1998-11-10', '081254322150', 'Banjarmasin', 'Perempuan', 'Islam', 'karyawan', 'rina', '123');

-- --------------------------------------------------------

--
-- Table structure for table `tb_penempatan_magang`
--

CREATE TABLE `tb_penempatan_magang` (
  `id_penempatan` int(11) NOT NULL,
  `id_permohonan` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `id_pendamping` int(11) NOT NULL,
  `status_magang` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_penempatan_magang`
--

INSERT INTO `tb_penempatan_magang` (`id_penempatan`, `id_permohonan`, `tanggal_mulai`, `tanggal_selesai`, `id_pendamping`, `status_magang`) VALUES
(3, 1, '2025-05-28', '2025-07-28', 5, 'Sedang Magang'),
(4, 3, '2025-06-02', '2025-07-02', 5, 'Magang Selesai'),
(5, 5, '2025-06-03', '2025-07-03', 6, 'Magang Selesai'),
(6, 6, '2025-06-03', '2025-07-03', 6, 'Magang Selesai'),
(7, 7, '2025-06-09', '2025-07-06', 5, 'Sedang Magang'),
(8, 9, '2025-06-09', '2025-07-09', 9, 'Magang Selesai'),
(9, 12, '2025-06-16', '2025-07-16', 9, 'Sedang Magang'),
(10, 13, '2025-06-16', '2025-06-23', 14, 'Magang Selesai'),
(11, 14, '2025-05-12', '2025-06-12', 9, 'Magang Selesai'),
(12, 16, '2025-06-23', '2025-08-12', 12, 'Magang Selesai'),
(13, 18, '2025-07-07', '2025-07-14', 12, 'Sedang Magang'),
(14, 19, '2025-06-30', '2025-07-30', 12, 'Magang Selesai'),
(15, 25, '2025-06-23', '2025-08-23', 9, 'Magang Selesai'),
(16, 28, '2025-06-30', '2025-07-11', 12, 'Sedang Magang'),
(17, 32, '2025-08-07', '2025-08-31', 12, 'Sedang Magang'),
(18, 38, '2025-08-19', '2025-10-03', 12, 'Magang Selesai'),
(19, 40, '2025-08-04', '2025-09-05', 15, 'Magang Selesai'),
(20, 41, '2025-09-09', '2025-10-09', 7, 'Magang Selesai'),
(22, 43, '2025-08-25', '2025-10-24', 14, 'Magang Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `tb_permohonan_magang`
--

CREATE TABLE `tb_permohonan_magang` (
  `id_permohonan` int(11) NOT NULL,
  `tanggal_permohonan` date NOT NULL,
  `id_peserta` int(11) NOT NULL,
  `nomor_kode` varchar(255) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `jurusan` varchar(255) NOT NULL,
  `keterampilan` text NOT NULL,
  `pengalaman` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `keterangan` text NOT NULL,
  `id_bidang` int(11) NOT NULL,
  `surat_magang` varchar(255) NOT NULL,
  `surat_balasan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_permohonan_magang`
--

INSERT INTO `tb_permohonan_magang` (`id_permohonan`, `tanggal_permohonan`, `id_peserta`, `nomor_kode`, `prodi`, `jurusan`, `keterampilan`, `pengalaman`, `status`, `keterangan`, `id_bidang`, `surat_magang`, `surat_balasan`) VALUES
(14, '2025-05-05', 14, '112244', 'Kesehatan', 'Psikolog', 'mampu menangani masalah stres, kecemasan, dn trauma', 'menangani seseorang dengan gangguan kecemasan', 'Diterima', 'sesuai ', 4, 'magang_1749737385_684adfa9913d8.pdf', 'balasan_684aed675125a1.13654977.pdf'),
(16, '2025-04-14', 16, '2110020049', 'Kesehatan', 'Gizi', 'mampu mengelola dan menganalisis dat gizi', 'mengikuti penyuluhan gizi di kecamatan', 'Diterima', 'sesuai', 11, 'magang_1749739238_684ae6e6c6c4b.pdf', 'balasan_684af145074cf5.64911812.pdf'),
(17, '2025-05-26', 17, '112245', 'TIK', 'Rekayasa Perangkat Lunak', 'memahami struktur data', 'mampu bekerjasama Tim', 'Diterima', 'sesuai', 14, 'magang_1749740520_684aebe817170.pdf', 'balasan_684af31668dd67.15860715.pdf'),
(18, '2025-06-30', 18, '112233', 'Kesehatan', 'Psikolog', 'menangani orang yang memiliki kekurangan percaya diri dan stress', 'menangani kasus gangguan jiwa', 'Diterima', 'sesuai', 11, 'magang_1749742605_684af40d1bd9c.pdf', 'balasan_684af440e2e8b1.34738848.pdf'),
(19, '2025-06-16', 19, '112234', 'teknik elektronika', 'teknik audio vidio', 'mengoperasikan kamera vidio serta sistem editing audio-vidio ', 'membuat vidio dokumenter sekolah', 'Diterima', 'sesuai ', 11, 'magang_1750052957_684fb05daaf28.pdf', 'balasan_684fba33632423.49428187.pdf'),
(20, '2025-05-26', 20, '2110010500', 'Kesehatan', 'Farmasi', 'memahami komposisi, cara kerja, efek samping, dan interaksi obat. ', 'Mengikuti pelatihan dan seminar farmasi memperkaya wawasan dan memperbarui pengetahuan', 'Ditolak', 'slott penuh', 0, 'magang_1750054253_684fb56d04c99.pdf', 'balasan_684fb9e2d69138.24046302.pdf'),
(21, '2025-06-25', 21, '112255', 'manajemen', 'manajemen perkantoran', 'Mampu berkomunikasi secara efektif, baik secara lisan maupun tertulis, sangat penting terutama dalam menyampaikan informasi ', 'Pengalaman menggunakan software seperti Microsoft Office', 'Diterima', 'sesuai', 4, 'magang_1750054584_684fb6b892988.pdf', 'balasan_685bbe7dcc6ff1.77695844.pdf'),
(22, '2025-05-26', 22, '230020024', 'manajemen', 'manajemen', 'Mampu menyusun sistem kerja yang teratur, mengelola dokumen dengan rapi, dan menyusun prioritas kerja agar semua tugas selesai tepat waktu.', 'Pengalaman dalam menangani tugas-tugas seperti pengarsipan, pengelolaan dokumen, penjadwalan pertemuan, dan penanganan surat masuk/keluar', 'Ditolak', 'slott full', 0, 'magang_1750054751_684fb75f98495.pdf', 'balasan_684fba90059fe9.73504448.pdf'),
(23, '2025-07-07', 23, '112266', 'TKJ', 'TKJ', 'Kemampuan untuk membuat topologi jaringan, mengatur perangkat keras jaringan (router, switch, access point)', 'Terlibat dalam proyek instalasi jaringan lokal di sekolah, laboratorium komputer, atau kantor', 'Ditolak', 'belum memenuhi kriteria bidang yang dibutuhkan', 0, 'magang_1750054936_684fb818de1e1.pdf', 'balasan_684fbae7867066.06499953.pdf'),
(24, '2025-06-13', 24, '230020052', 'kesehatan', 'perawat', 'Keperawatan Klinis Meliputi tindakan seperti memasang infus, injeksi, merawat luka, memberi obat sesuai dosis, dan pemantauan tanda-tanda vital pasien', 'mengikuti praktik klinik di rumah sakit, puskesmas, atau klinik', 'Ditolak', 'penerimaan magang sedang full', 0, 'magang_1750055284_684fb974a09de.pdf', 'balasan_684fbb16655f46.02239066.pdf'),
(25, '2025-06-18', 25, '112233', 'Kesehatan', 'perawat', 'memasang infus, injeksi, merawat luka, memberi obat sesuai dosis, dan pemantauan tanda-tanda vital pasien.', 'Menghadapi situasi darurat (emergency) seperti kecelakaan, serangan jantung, atau serangan asma memberikan pengalaman berharga dalam pengambilan keputusan cepat.', 'Diterima', 'sesuai', 6, 'magang_1750154980_68513ee4c4cee.pdf', 'balasan_68513f15245fa0.27077027.pdf'),
(28, '2025-06-25', 28, '112255', 'manajemen', 'manajemen perkantoran', 'Mampu mengelola dokumen fisik dan digital secara sistematis', 'menggunakan perangkat lunak seperti Microsoft Office (Word, Excel, PowerPoint, Outlook), Google Workspace, dan sistem manajemen dokumen digital.', 'Diterima', 'sesuai', 11, 'magang_1750843472_685bc050c71ee.pdf', 'balasan_685bc0a2e898a3.40184976.pdf'),
(29, '2025-06-25', 29, '112255', 'manajemen', 'manajemen perkantoran', 'Mampu mengelola dokumen fisik dan digital secara sistematis', 'menggunakan perangkat lunak seperti Microsoft Office (Word, Excel, PowerPoint, Outlook)', 'Diterima', 'ok saja', 14, 'magang_1750844566_685bc496c7b78.pdf', 'balasan_68be4651b1c420.46570680.pdf'),
(30, '2025-07-11', 30, '112246', 'TKJ', 'TKJ', 'tess', 'tess', 'Diterima', 'seuai', 6, 'magang_1752202706_68707dd2dd439.pdf', 'balasan_68707e12be5f04.71633456.pdf'),
(31, '2025-08-06', 31, '112345', 'TKJ', 'TKJ', 'ghafggah', 'ghaga', 'Diterima', 'sesuai', 11, 'magang_1754470444_6893182cf0bfa.pdf', 'balasan_6893185ef13030.62233164.pdf'),
(32, '2025-08-06', 32, '112236', 'TKJ', 'TKJ', 'fghjh', 'dghh', 'Diterima', 'seuai', 11, 'magang_1754470841_689319b9ee89f.pdf', 'balasan_689319f1e3ba96.81153346.pdf'),
(33, '2025-08-25', 33, '2110020001', 'teknologi informasi', 'teknik informatika', 'pemrograman web', 'pernah membuat aplikasi inventaris sekolah', 'Ditolak', 'tidk sesuai', 0, 'magang_1758791468_68d5072c88464.pdf', 'balasan_68d50a918e8a14.77532175.pdf'),
(34, '2025-08-04', 34, '2110020002', 'ekonomi dan bisnis', 'Akuntansi', 'menguasai microsoft word', 'pernah magang dikoperasi mahasiswa', 'Ditolak', 'kebijakan instansi', 0, 'magang_1758791691_68d5080b6606a.pdf', 'balasan_68d50ae9728255.05691596.pdf'),
(35, '2025-08-14', 35, '113322', 'teknik komputer dan jaringan', 'teknologi informasi', 'instalasi jaringan komputer', 'pernah membentu setting jaringan', 'Ditolak', 'tidak sesuai', 0, 'magang_1758791931_68d508fb334c0.pdf', 'balasan_68d50b1fbe7226.31338933.pdf'),
(36, '2025-09-01', 36, '113333', 'ekonomi dan bisnis', 'Akuntansi', 'menguasai microsoft exel', 'pernah membuat laporan koperasi', 'Ditolak', 'slot full', 0, 'magang_1758792190_68d509fe38a4c.pdf', 'balasan_68d50b5ab09f46.45893968.pdf'),
(38, '2025-08-18', 38, '2110010405', 'FTI', 'TI', 'Desain Grafis', 'membuat desain grafis', 'Diterima', 'sesuai jurusan', 11, 'magang_1759118640_68da05302bac0.pdf', 'balasan_68da0560b3be51.40687931.pdf'),
(39, '2025-09-22', 39, '2110020024', 'FTI', 'SI', 'membuat website', 'membuat website kampus', 'Diterima', 'sesuai', 4, 'magang_1759119024_68da06b0e45b6.pdf', 'balasan_68da06e73c2cc2.25181193.pdf'),
(40, '2025-08-04', 40, '112222', 'teknologi informasi', 'multimedia', 'desain animasi, desain grafis', 'membuat konten vidio  sekolah', 'Diterima', 'sesui kualifikasi', 14, 'magang_1759123578_68da187a9b0a0.pdf', 'balasan_68da1c35e3f490.42133387.pdf'),
(41, '2025-09-08', 41, '2110020024', 'Kesehatan', 'Psikolog', 'observasi, konseing dasar', 'volunteer konseling sekolah', 'Diterima', 'sesuai kualifikasi', 4, 'magang_1759123908_68da19c4f2151.pdf', 'balasan_68da1cba9e8e04.32908032.pdf'),
(42, '2025-08-25', 42, '112277', 'kesehatan', 'farmasi klinis ', 'meracik obat sederhana ', 'magng diapotek sekolah', 'Diterima', 'sesuai kualifikasi', 6, 'magang_1759124438_68da1bd6e895e.pdf', 'balasan_68da1d00d89a43.46527331.pdf'),
(43, '2025-08-25', 43, '112277', 'Kesehatan', 'farmasi klinis', 'meracik obat sederhana', 'magang diapotek sekolah', 'Diterima', 'sesuai kuaifikasi', 6, 'magang_1759125686_68da20b64b017.pdf', 'balasan_68da20f24364f0.13425078.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `tb_peserta`
--

CREATE TABLE `tb_peserta` (
  `id_peserta` int(11) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `alamat` varchar(50) DEFAULT NULL,
  `telepon` varchar(13) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `username` varchar(20) DEFAULT NULL,
  `password` varchar(20) DEFAULT NULL,
  `status_peserta` varchar(100) NOT NULL,
  `status_sekarang` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(100) NOT NULL,
  `instansi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_peserta`
--

INSERT INTO `tb_peserta` (`id_peserta`, `nama`, `alamat`, `telepon`, `email`, `username`, `password`, `status_peserta`, `status_sekarang`, `jenis_kelamin`, `instansi`) VALUES
(14, 'zahra putri', 'Martapura', '081254322133', 'zahraputrizahra506@gmail.com', '112244', '82599', 'Mahasiswa', 'Sedang Magang', 'Perempuan', 'STIKES'),
(16, 'Dinaa', 'Amuntai', '081254322121', 'dinaaa2000@gmail.com', '2110020049', '97833', 'Mahasiswa', 'Sedang Magang', 'Perempuan', 'Ulm'),
(19, 'rido', 'Banjarmasin', '081254322123', 'rido59526@gmail.com', '112234', '97966', 'Siswa', 'Sedang Magang', 'Laki-Laki', 'SMK 2 kandangan'),
(20, 'riski', 'Kotabaru', '081254322121', 'riski@gmail.com', '2110010500', '52045', 'Mahasiswa', '', 'Laki-Laki', 'STIKES'),
(22, 'dea', 'Kandangan', '083141025827', 'dea@gmail.com', '230020024', '57999', 'Mahasiswa', '', 'Perempuan', 'uniska'),
(23, 'dian', 'marabahan', '083141025825', 'dian@gmail.com', '112266', '37255', 'Siswa', '', 'Laki-Laki', 'SMK 2 marabahan'),
(24, 'juan', 'Martapura', '081254322131', 'juan@gmail.com', '230020052', '15800', 'Mahasiswa', '', 'Laki-Laki', 'STIKES'),
(25, 'Irull', 'Kandangan', '081254322127', 'irullirull251@gmail.com', '112233', '75877', 'Siswa', 'Sedang Magang', 'Laki-Laki', 'SMK 2 kandangan'),
(33, 'Andi Pratama', 'Jl. Merdeka Banjarmasin', '081254322190', 'andi.pratama@gmail.com', '2110020001', '99509', 'Mahasiswa', '', 'Laki-Laki', 'Ulm'),
(34, 'Siti Rahmawati', 'Jl. Veteran Banjarbaru', '081254322191', 'siti@gmail.com', '2110020002', '11584', 'Mahasiswa', '', 'Perempuan', 'UMB'),
(35, 'Dwi Saputra', 'Jl. Pelajar banjarbaru', '081254322193', 'dwi.saputra@gmail.com', '113322', '77805', 'Siswa', '', 'Laki-Laki', 'SMK 2 Banjarbaru'),
(36, 'Laila Fitria', 'Jl. A Yani Banjarmasin', '083141025894', 'laila@gmail.com', '113333', '60957', 'Siswa', '', 'Perempuan', 'smk 2 banjarmasin'),
(38, 'Herlambang', 'Banjarmasin', '081254322128', 'lambangboy3@gmail.com', '2110010405', '21929', 'Mahasiswa', 'Sedang Magang', 'Laki-Laki', 'UNISKA'),
(40, 'zena', 'Jl. Belitung Banjarmasin', '081254322180', 'zenaz8533@gmail.com', '112222', '57243', 'Siswa', 'Sedang Magang', 'Perempuan', 'SMKN 1 Banjarmasin'),
(41, 'sania deila puspita', 'Jl. adhyaksa 6 Banjarmasin', '081254322181', 'saniadeila0703@gmail.com', '2110020024', '43283', 'Mahasiswa', 'Sedang Magang', 'Perempuan', 'UNISKA'),
(43, 'puspita', 'Jl. A Yani Banjarbaru', '081254322183', 'saniadeilap@gmail.com', '112277', '57208', 'Siswa', 'Magang Selesai', 'Perempuan', 'SMK kesehatan Banjarbaru');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(20) DEFAULT NULL,
  `password` varchar(20) DEFAULT NULL,
  `bidang` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama`, `alamat`, `telepon`, `email`, `username`, `password`, `bidang`, `tanggal_lahir`) VALUES
(1, 'Administrator', 'Banjarmasin', '083141025823', 'sania2521@gmail.com', 'admin', '1234', 'Admin', '1990-05-27');

-- --------------------------------------------------------

--
-- Table structure for table `ttd`
--

CREATE TABLE `ttd` (
  `id_ttd` int(11) NOT NULL,
  `nip` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ttd`
--

INSERT INTO `ttd` (`id_ttd`, `nip`, `nama`, `jabatan`) VALUES
(1, '19730719 199302 1 002', 'Drs. M.HELFIANNOOR, M.Si', 'Kepala Dinas');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_absensi`
--
ALTER TABLE `tb_absensi`
  ADD PRIMARY KEY (`id_absensi`);

--
-- Indexes for table `tb_bidang`
--
ALTER TABLE `tb_bidang`
  ADD PRIMARY KEY (`id_bidang`);

--
-- Indexes for table `tb_kegiatan_magang`
--
ALTER TABLE `tb_kegiatan_magang`
  ADD PRIMARY KEY (`id_kegiatan`);

--
-- Indexes for table `tb_kritik`
--
ALTER TABLE `tb_kritik`
  ADD PRIMARY KEY (`id_kritik`);

--
-- Indexes for table `tb_nilai`
--
ALTER TABLE `tb_nilai`
  ADD PRIMARY KEY (`id_nilai`);

--
-- Indexes for table `tb_panik`
--
ALTER TABLE `tb_panik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_pendamping`
--
ALTER TABLE `tb_pendamping`
  ADD PRIMARY KEY (`id_pendamping`);

--
-- Indexes for table `tb_penempatan_magang`
--
ALTER TABLE `tb_penempatan_magang`
  ADD PRIMARY KEY (`id_penempatan`);

--
-- Indexes for table `tb_permohonan_magang`
--
ALTER TABLE `tb_permohonan_magang`
  ADD PRIMARY KEY (`id_permohonan`);

--
-- Indexes for table `tb_peserta`
--
ALTER TABLE `tb_peserta`
  ADD PRIMARY KEY (`id_peserta`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `ttd`
--
ALTER TABLE `ttd`
  ADD PRIMARY KEY (`id_ttd`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_absensi`
--
ALTER TABLE `tb_absensi`
  MODIFY `id_absensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `tb_bidang`
--
ALTER TABLE `tb_bidang`
  MODIFY `id_bidang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_kegiatan_magang`
--
ALTER TABLE `tb_kegiatan_magang`
  MODIFY `id_kegiatan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tb_kritik`
--
ALTER TABLE `tb_kritik`
  MODIFY `id_kritik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tb_nilai`
--
ALTER TABLE `tb_nilai`
  MODIFY `id_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tb_panik`
--
ALTER TABLE `tb_panik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tb_pendamping`
--
ALTER TABLE `tb_pendamping`
  MODIFY `id_pendamping` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tb_penempatan_magang`
--
ALTER TABLE `tb_penempatan_magang`
  MODIFY `id_penempatan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tb_permohonan_magang`
--
ALTER TABLE `tb_permohonan_magang`
  MODIFY `id_permohonan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `tb_peserta`
--
ALTER TABLE `tb_peserta`
  MODIFY `id_peserta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ttd`
--
ALTER TABLE `ttd`
  MODIFY `id_ttd` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
