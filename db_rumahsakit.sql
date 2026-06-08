-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 08, 2026 at 08:01 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rumahsakit`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `spesialisasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama`, `spesialisasi`) VALUES
(1, 'dr. Andi Pratama, Sp.A', 'Anak'),
(2, 'dr. Siska Utami, Sp.PD', 'Penyakit Dalam'),
(3, 'dr. Budi Setiawan, Sp.B', 'Bedah'),
(4, 'dr. Citra Lestari, Sp.M', 'Mata'),
(5, 'dr. Rian Hidayat, Sp.THT', 'THT');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `no_rm` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text,
  `no_hp` varchar(15) DEFAULT NULL,
  `jenis_kel` enum('L','P') DEFAULT NULL,
  `jenis_layanan` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`no_rm`, `nama`, `alamat`, `no_hp`, `jenis_kel`, `jenis_layanan`, `tgl_lahir`) VALUES
('RM-00001', 'Ahmad Subarjo', 'Jl. Merdeka No. 12', '081234567890', 'L', 'BPJS', '1985-04-12'),
('RM-00002', 'Siti Aminah', 'Jl. Mawar No. 45', '085712345678', 'P', 'Umum', '1992-11-23'),
('RM-00003', 'Budi Santoso', 'Jl. Sudirman No. 88', '081398765432', 'L', 'Asuransi Swasta', '1978-08-05'),
('RM-00004', 'Citra Dewi', 'Jl. Melati No. 7', '081911223344', 'P', 'BPJS', '2000-01-15'),
('RM-00005', 'Dedi Kurniawan', 'Jl. Pahlawan No. 21', '082155667788', 'L', 'Umum', '1995-06-30'),
('RM-00006', 'Eka Putri', 'Jl. Kenanga No. 14', '087899001122', 'P', 'BPJS', '1988-09-18'),
('RM-00007', 'Fahmi Idris', 'Jl. Gajah Mada No. 9', '081122334455', 'L', 'Asuransi Swasta', '1965-12-25'),
('RM-00008', 'Gita Permata', 'Jl. Anggrek No. 33', '085233445566', 'P', 'Umum', '1993-03-03'),
('RM-00009', 'Hadi Wijaya', 'Jl. Diponegoro No. 54', '081277889900', 'L', 'BPJS', '1970-07-19'),
('RM-00010', 'Indah Lestari', 'Jl. Cempaka No. 2', '085644556677', 'P', 'Umum', '2002-10-10'),
('RM-00011', 'Joko Susilo', 'Jl. Pemuda No. 11A', '081311112222', 'L', 'BPJS', '1982-02-28'),
('RM-00012', 'Kartika Sari', 'Jl. Dahlia No. 19', '081933334444', 'P', 'Asuransi Swasta', '1997-05-14'),
('RM-00013', 'Lukman Hakim', 'Jl. Hayam Wuruk No. 76', '082255556666', 'L', 'Umum', '1961-08-08'),
('RM-00014', 'Novianti', 'Jl. Flamboyan No. 5', '087766667777', 'P', 'BPJS', '1989-12-01'),
('RM-00015', 'Rian Hidayat', 'Jl. Tanjung No. 40', '081288889999', 'L', 'Umum', '1994-01-20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`no_rm`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
