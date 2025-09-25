<?php
$host = "localhost";
$user = "root"; // ganti kalau pakai user lain
$pass = "";     // isi password MySQL kalau ada
$db   = "pos_resto_amjad";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
