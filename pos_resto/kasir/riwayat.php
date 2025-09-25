<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

$result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">💼 POS Resto - Kasir</a>
            <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">📜 Riwayat Transaksi</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Order</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Kembalian</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?= $row['order_code'] ?></span></td>
                                        <td><?= date("d-m-Y H:i", strtotime($row['order_date'])) ?></td>
                                        <td><b>Rp <?= number_format($row['order_amount'], 0, ',', '.') ?></b></td>
                                        <td>Rp <?= number_format($row['order_change'], 0, ',', '.') ?></td>
                                        <td>
                                            <?php if ($row['order_status'] == "success"): ?>
                                                <span class="badge bg-success">Sukses</span>
                                            <?php elseif ($row['order_status'] == "pending"): ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Batal</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada transaksi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <a href="index.php" class="btn btn-secondary mt-3">⬅ Kembali</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>