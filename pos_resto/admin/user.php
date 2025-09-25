<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil role untuk dropdown
$roles = $conn->query("SELECT * FROM roles");

// Tambah user
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // hashing sederhana
    $role_id = $_POST['role'];

    $sql = "INSERT INTO users (role_id, name, email, password) 
            VALUES ('$role_id', '$nama', '$email', '$password')";
    $conn->query($sql);
    header("Location: user.php");
}

// Hapus user
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM users WHERE id=$id";
    $conn->query($sql);
    header("Location: user.php");
}

$result = $conn->query("SELECT users.*, roles.name AS role_name 
                        FROM users 
                        JOIN roles ON users.role_id = roles.id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">👨‍💼 Admin - Kelola User Resto Amjad</span>
        <a href="index.php" class="btn btn-outline-light btn-sm">⬅ Dashboard</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">➕ Tambah User</h4>
        </div>
        <div class="card-body">
            <!-- Form Tambah User -->
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
                </div>
                <div class="col-md-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="col-md-2">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <?php while ($row = $roles->fetch_assoc()) { ?>
                            <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel User -->
    <div class="card mt-4 shadow">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">📋 Daftar User</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><span class="badge bg-info"><?= $row['role_name'] ?></span></td>
                                <td class="text-center">
                                    <a href="user.php?hapus=<?= $row['id'] ?>" 
                                       onclick="return confirm('Hapus user ini?')" 
                                       class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php if ($result->num_rows == 0): ?>
                    <div class="alert alert-warning text-center">Belum ada user yang terdaftar.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
