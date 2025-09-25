<?php

$id = isset($_GET['id']) ? $_GET['edit'] : '';

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $query = mysqli_query($koneksi, "SELECT * FROM contact WHERE id = '$id'");
    $rowEdit = mysqli_fetch_assoc($query);

    $title = "Edit contact";
} else {
    $title = "Tambah contact";
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = mysqli_query($koneksi, "DELETE FROM contact WHERE id = '$id'");

    header("location:?page=contact&hapus=berhasil");
}

if (isset($_POST['simpan'])) {
    $title = $_POST['title'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $fax = $_POST['fax'];
    $address = $_POST['address'];

    if ($id) {
        // ini query update
        $update = mysqli_query($koneksi, "UPDATE contact SET title = '$title', email = '$email', phone = '$phone', fax = '$fax', address = '$address' WHERE id = '$id'");
        if ($update) {
            header("location:?page=contact&ubah=berhasil");
        }
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO contact (title, email, phone, fax, address) VALUES ('$title', '$email', '$phone', '$fax', '$address')");
        if ($insert) {
            header("location:?page=contact&tambah=berhasil");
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
            <form method="POST" enctype="multipart/form-data">
    <div class="form-group mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control"
               value="<?php echo ($id) ? $rowEdit['title'] : '' ?>"
               placeholder="Masukkan judul" required autofocus>
    </div>

    <div class="form-group mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="<?php echo ($id) ? $rowEdit['email'] : '' ?>"
               placeholder="Masukkan alamat email" required>
    </div>

    <div class="form-group mb-3">
        <label>Phone</label>
        <input type="number" name="phone" class="form-control"
               value="<?php echo ($id) ? $rowEdit['phone'] : '' ?>"
               placeholder="Masukkan nomor telepon" required>
    </div>

    <div class="form-group mb-3">
        <label>Fax</label>
        <input type="text" name="fax" class="form-control"
               value="<?php echo ($id) ? $rowEdit['fax'] : '' ?>"
               placeholder="Masukkan nomor fax" required>
    </div>

    <div class="form-group mb-3">
        <label>Address</label>
        <input type="text" name="address" class="form-control"
               value="<?php echo ($id) ? $rowEdit['address'] : '' ?>"
               placeholder="Masukkan alamat lengkap" required>
    </div>

    <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
    <a href="?page=contact" class="btn btn-secondary">Kembali</a>
</form>

        </div>
    </div>
</div>