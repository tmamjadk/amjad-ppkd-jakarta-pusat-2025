<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kasir - POS Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">POS Resto - Kasir</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    👋 <?= $_SESSION['name']; ?>
                </span>
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg p-4">
                    <h3 class="text-center text-primary mb-4">💼 Menu Kasir</h3>
                    <div class="d-grid gap-3">
                        <a href="transaksi.php" class="btn btn-primary btn-lg">➕ Transaksi Baru</a>
                        <a href="riwayat.php" class="btn btn-success btn-lg">📜 Riwayat Transaksi</a>
                        <a href="../auth/logout.php" class="btn btn-danger btn-lg">🚪 Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>