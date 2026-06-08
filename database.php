<?php

class Database {
    // Properti untuk menyimpan konfigurasi database
    private $host = "localhost";
    private $username = "root";
    private $password = ""; // Kosongkan jika menggunakan XAMPP bawaan
    private $database = "db_rumahsakit";
    public $koneksi;

    // Constructor: otomatis berjalan saat objek dibuat
    public function __construct() {
        // Membuat koneksi ke MySQL menggunakan OOP MySQLi
        $this->koneksi = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Memeriksa apakah koneksi gagal
        if ($this->koneksi->connect_error) {
            die("Koneksi database gagal: " . $this->koneksi->connect_error);
        }

        // Pesan sukses jika berhasil terhubung
        echo "Anjay Koneksi Berhasil! Anda telah terhubung ke database: " . $this->database . "<br>";
    }
}

// Menginstansiasi objek (membuat instance dari class Database)
// Ini akan otomatis memicu fungsi __construct() di atas
$db = new Database();

?>