<?php
// Menyisipkan file database.php agar bisa menggunakan class Database
require_once 'database.php';

// Class Pasien mewarisi (extends) semua properti dan method dari class Database
class Pasien extends Database {
    
    // Method untuk mengambil semua data dari tabel pasien
    public function tampilkanSemua() {
        $sql = "SELECT * FROM pasien";
        
        // Menggunakan properti $this->koneksi yang diwarisi dari class Database
        $result = $this->koneksi->query($sql);
        
        return $result;
    }
}

// Menginstansiasi objek dari class Pasien
$pasienBaru = new Pasien();
$dataPasien = $pasienBaru->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Semua Pasien</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Daftar Semua Pasien - DB Rumah Sakit</h2>

    <table>
        <thead>
            <tr>
                <th>No. RM</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Jenis Kelamin</th>
                <th>Jenis Layanan</th>
                <th>Tanggal Lahir</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Memeriksa apakah ada data pasien di dalam tabel
            if ($dataPasien->num_rows > 0) {
                // Melakukan perulangan untuk menampilkan setiap baris data
                while($row = $dataPasien->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['no_rm']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";
                    echo "<td>" . ($row['jenis_kel'] == 'L' ? 'Laki-laki' : 'Perempuan') . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis_layanan']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tgl_lahir']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data pasien.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>