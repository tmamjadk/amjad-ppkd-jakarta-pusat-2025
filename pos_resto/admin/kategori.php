<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

// Tambah kategori
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $sql = "INSERT INTO categories (category_name) VALUES ('$nama')";
    $conn->query($sql);
    header("Location: kategori.php");
    exit;
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM categories WHERE id=$id";
    $conn->query($sql);
    header("Location: kategori.php");
    exit;
}

$result = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori - Admin POS Resto Amjad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">⚙️ POS Resto - Admin</a>
            <div class="d-flex">
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-primary fw-bold">📂 Kelola Kategori Produk</h3>
            <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
        </div>

        <!-- Form Tambah Kategori -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                ➕ Tambah Kategori Baru
            </div>
            <div class="card-body">
                <form method="POST" class="row g-2">
                    <div class="col-md-10">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Kategori" required>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Kategori -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                📋 Daftar Kategori
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th style="width:5%">No</th>
                                <th>Nama Kategori</th>
                                <th style="width:15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="text-start"><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td>
                                        <a href="kategori.php?hapus=<?= $row['id'] ?>"
                                            onclick="return confirm('Hapus kategori ini?')"
                                            class="btn btn-danger btn-sm">🗑 Hapus</a>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if ($result->num_rows == 0): ?>
                                <tr>
                                    <td colspan="3" class="text-muted">Belum ada kategori.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>