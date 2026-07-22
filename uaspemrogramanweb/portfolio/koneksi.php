<?php
// File ini berfungsi untuk menghubungkan website ke database MySQL.
// Kita memakai mysqli karena lebih sederhana untuk pemula.

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'db_porfolio';

// Membuat koneksi ke database
$conn = new mysqli($host, $user, $password, $database);

// Jika koneksi gagal, tampilkan pesan error
if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}
?>
