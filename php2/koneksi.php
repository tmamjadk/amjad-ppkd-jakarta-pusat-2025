<?php
$host = "localhost";    // Server database
$user = "root";         // Username MySQL
$pass = "";             // Password MySQL
$db   = "nama_database"; // Nama database

// Buat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi berhasil!";
