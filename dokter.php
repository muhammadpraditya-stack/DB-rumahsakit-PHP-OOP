<?php
// Menyisipkan file database.php agar bisa menggunakan class Database
require_once 'database.php';

// Class Dokter mewarisi (extends) semua properti dan method dari class Database
class Dokter extends Database {
    
    // Method untuk mengambil semua data dari tabel dokter
    public function tampilkanSemua() {
        $sql = "SELECT * FROM dokter";
        
        // Menggunakan properti $this->koneksi yang diwarisi dari class Database
        $result = $this->koneksi->query($sql);
        
        return $result;
    }
}

// Menginstansiasi objek dari class Dokter
$dokterBaru = new Dokter();
$dataDokter = $dokterBaru->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Semua Dokter</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #008CBA; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Daftar Semua Dokter - DB Rumah Sakit</h2>

    <table>
        <thead>
            <tr>
                <th>ID Dokter</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Memeriksa apakah ada data dokter di dalam tabel
            if ($dataDokter->num_rows > 0) {
                // Melakukan perulangan untuk menampilkan setiap baris data
                while($row = $dataDokter->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id_dokter']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['spesialisasi']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>Belum ada data dokter.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>