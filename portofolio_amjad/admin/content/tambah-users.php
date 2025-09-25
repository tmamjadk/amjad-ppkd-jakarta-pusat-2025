<?php

$id = isset($_GET['id']) ? $_GET['edit'] : '';

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$id'");
    $rowEdit = mysqli_fetch_assoc($query);

    $title = "Edit Users";
} else {
    $title = "Tambah Users";
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = mysqli_query($koneksi, "DELETE FROM users WHERE id = '$id'");

    header("location:?page=users&hapus=berhasil");
}

if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password =  ($_POST['password']) ? $_POST['password'] : $rowEdit['password'];

    if ($id) {
        // ini query update
        $update = mysqli_query($koneksi, "UPDATE users SET username = '$username', email = '$email', password = '$password' WHERE id = '$id'");
        if ($update) {
            header("location:?page=users&ubah=berhasil");
        }
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");
        if ($insert) {
            header("location:?page=users&tambah=berhasil");
        }
    }
}


?>


<!-- FORM TAMBAH / EDIT USER -->
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="m-0 font-weight-bold text-primary">
                <?php echo $title; ?>
            </h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo ($id) ? $rowEdit['username'] : '' ?>" required autofocus>
                </div>
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo ($id) ? $rowEdit['email'] : '' ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" value="<?php echo ($id) ? $rowEdit['password'] : '' ?>" required>
                </div>
                <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
                <a href="?page=users" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>