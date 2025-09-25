<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
if ($_SESSION['role_id'] != 1) { // hanya admin
    echo "Akses ditolak!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - POS Resto</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 220px;
            height: 100%;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.2);
            padding-left: 30px;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }

        .navbar-custom {
            background: #fff;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-custom h4 {
            margin: 0;
            color: #2a5298;
        }

        .btn-logout {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #a71d2a;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>POS Resto Amjad</h3>
        <a href="produk.php">📦 Kelola Produk</a>
        <a href="kategori.php">📂 Kelola Kategori</a>
        <a href="user.php">👤 Kelola User</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="navbar-custom">
            <h4>Dashboard Admin Resto Amjad</h4>
            <span>👋 Halo, <b><?php echo $_SESSION['name']; ?></b></span>
        </div>

        <div class="mt-4">
            <h2>Selamat Datang, <?php echo $_SESSION['name']; ?> (Administrator)</h2>
            <p class="text-muted">Gunakan menu di sidebar untuk mengelola data.</p>
        </div>
    </div>
</body>

</html>
