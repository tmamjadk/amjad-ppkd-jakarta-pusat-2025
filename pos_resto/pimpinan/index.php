<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role_id'] != 3) {
    echo "Akses ditolak!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Pimpinan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">POS Resto - Pimpinan</a>
            <div class="d-flex">
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-5">
        <div class="card shadow-lg p-4">
            <h3 class="text-center text-primary mb-4">📊 Dashboard Pimpinan</h3>
            <div class="list-group">
                <a href="laporan.php" class="list-group-item list-group-item-action">
                    📊 Laporan Penjualan
                </a>
                <a href="../auth/logout.php" class="list-group-item list-group-item-action text-danger">
                    🚪 Logout
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>