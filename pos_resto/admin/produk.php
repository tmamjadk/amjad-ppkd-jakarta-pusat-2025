<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil kategori untuk dropdown
$kategori = $conn->query("SELECT * FROM categories");

// Tambah produk
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori_id = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $sql = "INSERT INTO products (category_id, product_name, product_price, product_description, is_active) 
            VALUES ('$kategori_id', '$nama', '$harga', '$deskripsi', '$aktif')";
    $conn->query($sql);
    header("Location: produk.php");
}

// Hapus produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM products WHERE id=$id";
    $conn->query($sql);
    header("Location: produk.php");
}

$result = $conn->query("SELECT products.*, categories.category_name 
                        FROM products 
                        JOIN categories ON products.category_id = categories.id");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Produk - Admin POS Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold">📦 Admin - Kelola Produk Resto Amjad</span>
            <a href="index.php" class="btn btn-outline-light btn-sm">⬅ Dashboard</a>
        </div>
    </nav>

    <div class="container mt-4">

        <!-- Card Tambah Produk -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">➕ Tambah Produk Baru</h5>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Produk" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="harga" class="form-control" placeholder="Harga" required>
                    </div>
                    <div class="col-md-3">
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while ($row = $kategori->fetch_assoc()) { ?>
                                <option value="<?= $row['id'] ?>"><?= $row['category_name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi">
                    </div>
                    <div class="col-md-1 d-flex align-items-center">
                        <div class="form-check">
                            <input type="checkbox" name="aktif" class="form-check-input" id="aktif">
                            <label for="aktif" class="form-check-label">Aktif</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="tambah" class="btn btn-success">Tambah Produk</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Daftar Produk -->
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">📋 Daftar Produk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td>Rp <?= number_format($row['product_price'], 0, ',', '.') ?></td>
                                    <td><?= htmlspecialchars($row['product_description'] ?? 'Tidak ada deskripsi') ?></td>

                                    <td>
                                        <span class="badge <?= $row['is_active'] ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $row['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="produk.php?hapus=<?= $row['id'] ?>"
                                            onclick="return confirm('Hapus produk ini?')"
                                            class="btn btn-danger btn-sm">🗑 Hapus</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php if ($result->num_rows == 0): ?>
                        <div class="alert alert-warning text-center">Belum ada produk yang terdaftar.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>