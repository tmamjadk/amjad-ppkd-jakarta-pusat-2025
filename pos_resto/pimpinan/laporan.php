<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// hanya role pimpinan yang boleh akses
if ($_SESSION['role_id'] != 3) {
    echo "Akses ditolak!";
    exit;
}

include '../config/db.php';

// Total penjualan
$total_transaksi = $conn->query("SELECT COUNT(DISTINCT order_id) as jumlah FROM order_details")
    ->fetch_assoc()['jumlah'] ?? 0;

// Jumlah transaksi
$total_sales = $conn->query("SELECT SUM(order_subtotal) as total FROM order_details")
    ->fetch_assoc()['total'] ?? 0;

// Produk terlaris
$top_products = $conn->query("
    SELECT p.product_name, SUM(od.qty) as total_qty
    FROM order_details od
    JOIN products p ON od.product_id = p.id
    GROUP BY od.product_id
    ORDER BY total_qty DESC
    LIMIT 5
");

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Pimpinan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f9f9f9;
        }

        h2 {
            color: #333;
        }

        .summary {
            margin-bottom: 20px;
        }

        .summary p {
            font-size: 16px;
        }

        table {
            border-collapse: collapse;
            width: 50%;
            background: #fff;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <h2>📊 Laporan Penjualan</h2>

    <div class="summary">
        <p><b>Total Omset:</b> Rp <?= number_format($total_sales, 0, ',', '.') ?></p>
        <p><b>Jumlah Transaksi:</b> <?= $total_transaksi ?></p>
    </div>

    <h3>🏆 Produk Terlaris</h3>
    <table>
        <tr>
            <th>Produk</th>
            <th>Total Terjual</th>
        </tr>
        <?php if ($top_products->num_rows > 0): ?>
            <?php while ($row = $top_products->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td><?= $row['total_qty'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="2">Belum ada data penjualan.</td>
            </tr>
        <?php endif; ?>
    </table>

    <a href="index.php">⬅ Kembali ke Dashboard</a>
</body>

</html>