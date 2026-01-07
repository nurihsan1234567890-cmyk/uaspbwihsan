<?php
$host = "localhost";
$user = "root";      // Ganti 'admin' menjadi 'root'
$pass = "";          // Kosongkan password (hapus jika ada isinya)
$db   = "fitedu";    // Pastikan nama database ini BENAR ada di phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>