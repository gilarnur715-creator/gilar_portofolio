-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2025 at 03:13 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_galar_web`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_biodata`
--

CREATE TABLE `tbl_biodata` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `profesi` varchar(100) DEFAULT NULL,
  `deskripsi_singkat` text DEFAULT NULL,
  `foto_hero` varchar(255) DEFAULT NULL,
  `foto_profile` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `github_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `instagram_link` varchar(255) DEFAULT NULL,
  `tentang_saya_paragraf1` text DEFAULT NULL,
  `tentang_saya_paragraf2` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_biodata`
--

INSERT INTO `tbl_biodata` (`id`, `nama_lengkap`, `profesi`, `deskripsi_singkat`, `foto_hero`, `foto_profile`, `email`, `github_link`, `linkedin_link`, `instagram_link`, `tentang_saya_paragraf1`, `tentang_saya_paragraf2`) VALUES
(1, 'Gilar Nur Majid', 'Web Developer', 'Seorang web developer pemula yang sedang membangun portofolio profesional.', 'public/assets/img/project-1.jpg', 'public/assets/img/project-1.jpg', 'gilar@example.com', 'https://github.com/gilarnurmajid', 'https://www.linkedin.com/in/gilarnurmajid', 'https://www.instagram.com/gilar_nurmajid', 'Saya adalah Gilar Nur Majid, lulusan SD Sudajaya Hilir 3, SMP Al Ittihad, dan MAN 1 Sukabumi. Sejak sekolah, saya sudah tertarik dengan dunia teknologi dan mulai belajar pemrograman secara mandiri. Ketertarikan tersebut membawa saya untuk terus mengembangkan kemampuan dalam membuat website dan aplikasi sederhana.', 'Saat ini saya fokus mendalami HTML, CSS, JavaScript, dan Bootstrap 5 untuk membangun website portofolio. Selain itu, saya juga mulai mempelajari backend serta database agar bisa membuat sistem yang dinamis dan memiliki fitur CRUD. Saya memiliki tujuan untuk terus berkembang dan menghasilkan karya-karya yang bermanfaat.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_keahlian`
--

CREATE TABLE `tbl_keahlian` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `nama_keahlian` varchar(50) DEFAULT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_keahlian`
--

INSERT INTO `tbl_keahlian` (`id`, `biodata_id`, `nama_keahlian`, `icon_class`, `deskripsi`) VALUES
(1, 1, 'HTML', 'HTML', 'tes');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pendidikan`
--

CREATE TABLE `tbl_pendidikan` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `nama_sekolah` varchar(255) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tahun_mulai` char(4) DEFAULT NULL,
  `tahun_selesai` char(4) DEFAULT NULL,
  `deskripsi_singkat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pendidikan`
--

INSERT INTO `tbl_pendidikan` (`id`, `biodata_id`, `nama_sekolah`, `jurusan`, `tahun_mulai`, `tahun_selesai`, `deskripsi_singkat`) VALUES
(1, 1, 'SD Sudajaya Hilir 3', '-', '2010', '2016', 'Menempuh pendidikan dasar dan mengikuti berbagai kegiatan sekolah.'),
(2, 1, 'SMP Al Ittihad', '-', '2016', '2019', 'Menyelesaikan pendidikan menengah pertama dan aktif dalam kegiatan organisasi serta ekstrakurikuler.'),
(3, 1, 'MAN 1 Sukabumi', 'Ilmu Pengetahuan Alam', '2019', '2022', 'Mengambil jurusan IPA dan mulai mendalami minat di bidang teknologi dan komputer.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengalaman`
--

CREATE TABLE `tbl_pengalaman` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `nama_perusahaan` varchar(200) DEFAULT NULL,
  `tahun_mulai_bulan` varchar(50) DEFAULT NULL,
  `tahun_selesai_bulan` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pengalaman`
--

INSERT INTO `tbl_pengalaman` (`id`, `biodata_id`, `jabatan`, `nama_perusahaan`, `tahun_mulai_bulan`, `tahun_selesai_bulan`, `deskripsi`) VALUES
(1, 1, 'Freelance Web Developer', 'Project Pribadi', '2022-07', '2023-12', 'Mengerjakan berbagai website sederhana untuk portofolio, termasuk landing page dan personal website.'),
(2, 1, 'Front-End Intern', 'Studio Kreatif Sukabumi', '2023-01', '2023-06', 'Membantu membuat tampilan website menggunakan HTML, CSS, JavaScript, dan Bootstrap 5.'),
(3, 1, 'IT Support', 'UMKM Lokal Sukabumi', '2024-01', '2024-10', 'Mengelola website toko dan membantu maintenance sistem digital UMKM.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_proyek`
--

CREATE TABLE `tbl_proyek` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `nama_proyek` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar_proyek` varchar(255) DEFAULT NULL,
  `demo_link` varchar(255) DEFAULT NULL,
  `kode_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_proyek`
--

INSERT INTO `tbl_proyek` (`id`, `biodata_id`, `nama_proyek`, `deskripsi`, `gambar_proyek`, `demo_link`, `kode_link`) VALUES
(1, 1, 'Portfolio Website', 'Website portfolio pribadi yang dibuat menggunakan HTML, CSS, JavaScript, dan Bootstrap 5 untuk menampilkan biodata, keahlian, dan proyek-proyek.', 'assets/img/project-1.jpg', 'https://example.com/portfolio', 'https://github.com/gilarnurmajid/portfolio'),
(2, 1, 'Landing Page UMKM', 'Landing page sederhana untuk UMKM lokal, menampilkan produk, deskripsi usaha, dan kontak. Dibangun dengan Bootstrap 5 dan desain responsif.', 'assets/img/project-2.jpg', 'https://example.com/umkm-landing', 'https://github.com/gilarnurmajid/umkm-landing'),
(3, 1, 'To-Do App JavaScript', 'Aplikasi to-do list sederhana menggunakan JavaScript murni (Vanilla JS). Mendukung fitur tambah, hapus, serta penyimpanan data di localStorage.', 'assets/img/project-3.jpg', 'https://example.com/todo-app', 'https://github.com/gilarnurmajid/todo-app');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_biodata`
--
ALTER TABLE `tbl_biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_keahlian`
--
ALTER TABLE `tbl_keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `tbl_pengalaman`
--
ALTER TABLE `tbl_pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `tbl_proyek`
--
ALTER TABLE `tbl_proyek`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_biodata`
--
ALTER TABLE `tbl_biodata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_keahlian`
--
ALTER TABLE `tbl_keahlian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_pengalaman`
--
ALTER TABLE `tbl_pengalaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_proyek`
--
ALTER TABLE `tbl_proyek`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_keahlian`
--
ALTER TABLE `tbl_keahlian`
  ADD CONSTRAINT `tbl_keahlian_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `tbl_biodata` (`id`);

--
-- Constraints for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  ADD CONSTRAINT `tbl_pendidikan_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `tbl_biodata` (`id`);

--
-- Constraints for table `tbl_pengalaman`
--
ALTER TABLE `tbl_pengalaman`
  ADD CONSTRAINT `tbl_pengalaman_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `tbl_biodata` (`id`);

--
-- Constraints for table `tbl_proyek`
--
ALTER TABLE `tbl_proyek`
  ADD CONSTRAINT `tbl_proyek_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `tbl_biodata` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
