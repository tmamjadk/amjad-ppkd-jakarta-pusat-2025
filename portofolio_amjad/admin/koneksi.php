<?php

$_HOST = 'localhost';
$_USERNAME = 'root';
$_PASSWORD = '';
$_DATABASE = 'portofolio_minggu';

$koneksi = mysqli_connect($_HOST, $_USERNAME, $_PASSWORD, $_DATABASE);

if (!$koneksi) {
    echo " Koneksi gagal";
}
