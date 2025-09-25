<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/db.php';

// Ambil data produk
$products = $conn->query("SELECT * FROM products WHERE is_active=1");

if (isset($_POST['submit'])) {
    $product_id = intval($_POST['product_id']);
    $qty = intval($_POST['qty']);
    $paid = intval($_POST['paid']); // uang dibayar customer

    // Ambil harga produk
    $p = $conn->query("SELECT * FROM products WHERE id=$product_id")->fetch_assoc();
    $subtotal = $p['product_price'] * $qty;

    // Hitung kembalian
    $change = $paid - $subtotal;
    if ($change < 0) {
        $error = "⚠️ Uang dibayar kurang!";
    } else {
        // Simpan order
        $conn->query("INSERT INTO orders (order_code, order_date, order_amount, order_paid, order_change, order_status, created_at) 
                      VALUES (UUID(), NOW(), '$subtotal', '$paid', '$change', 'success', NOW())");
        $order_id = $conn->insert_id;

        // Simpan detail order
        $conn->query("INSERT INTO order_details (order_id, product_id, qty, order_price, order_subtotal, created_at) 
                      VALUES ('$order_id', '$product_id', '$qty', '" . $p['product_price'] . "', '$subtotal', NOW())");

        $success = "✅ Transaksi berhasil! Total: Rp " . number_format($subtotal,0,',','.') . 
                   " | Dibayar: Rp " . number_format($paid,0,',','.') . 
                   " | Kembalian: Rp " . number_format($change,0,',','.');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">💰 Transaksi Penjualan</div>
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php elseif (isset($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Pilih Produk</label>
                    <select name="product_id" class="form-select" required>
                        <?php while ($row = $products->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>">
                                <?= $row['product_name'] ?> - Rp <?= number_format($row['product_price'],0,',','.') ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Qty</label>
                    <input type="number" name="qty" class="form-control" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Uang Dibayar</label>
                    <input type="number" name="paid" class="form-control" min="0" required>
                </div>
                <button type="submit" name="submit" class="btn btn-success">Proses</button>
                <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
