<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/db.php';
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Stok Produk</title>
</head>

<body>
    <h2>Stok Produk</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['product_name'] ?></td>
                <td><?= $row['product_price'] ?></td>
                <td><?= $row['stock'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php">Kembali</a>
</body>

</html>