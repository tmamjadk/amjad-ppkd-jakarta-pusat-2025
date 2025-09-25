<?php
session_start();

// Kalau belum login → redirect ke login
if (!isset($_SESSION['role_id'])) {
    header("Location: auth/login.php");
    exit();
}

// Redirect sesuai role
switch ($_SESSION['role_id']) {
    case 1: // Admin / Super Admin
        header("Location: admin/produk.php");
        break;
    case 2: // Kasir
        header("Location: kasir/transaksi.php");
        break;
    case 3: // Pimpinan
        header("Location: pimpinan/laporan.php");
        break;
    default:
        // Kalau role tidak dikenali, logout paksa
        session_destroy();
        header("Location: auth/login.php");
        break;
}
exit();
?>
