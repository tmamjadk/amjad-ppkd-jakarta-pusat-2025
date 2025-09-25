<?php

$id = isset($_GET['id']) ? $_GET['edit'] : '';

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $query = mysqli_query($koneksi, "SELECT * FROM portofolio WHERE id = '$id'");
    $rowEdit = mysqli_fetch_assoc($query);

    $title = "Edit portofolio";
} else {
    $title = "Tambah portofolio";
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = mysqli_query($koneksi, "DELETE FROM portofolio WHERE id = '$id'");

    header("location:?page=portofolio&hapus=berhasil");
}

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    // jika gambar terupload
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $type = mime_content_type($tmp_name);

        $ext_allowed = ["image/png", "image/jpg", "image/jpeg"];

        if (!in_array($type, $ext_allowed)) {
            echo "Extensi file tidak diizinkan";
            exit;
        }

        $path = "uploads/";
        if (!is_dir($path)) mkdir($path);

        $image_name = md5($image) . "." . pathinfo($image, PATHINFO_EXTENSION);
        $target_files = $path . $image_name;

        if (move_uploaded_file($tmp_name, $target_files)) {
            echo "Upload berhasil";
        } else {
            echo "Upload gagal";
        }
    }

    if ($id) {
        // ini query update
        $update = mysqli_query($koneksi, "UPDATE portofolio SET title = '$title', judul = '$judul', description = '$description', image = '$image_name' WHERE id = '$id'");
        if ($update) {
            header("location:?page=portofolio&ubah=berhasil");
        }
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO portofolio (title, judul, description, image) VALUES ('$title', '$judul', '$description', '$image_name')");
        if ($insert) {
            header("location:?page=portofolio&tambah=berhasil");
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
                    <label>judul</label>
                    <input type="text" name="judul" class="form-control" value="<?php echo ($id) ? $rowEdit['judul'] : '' ?>" required autofocus>
                </div>
                <div class="form-group mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo ($id) ? $rowEdit['title'] : '' ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label>Description</label>
                    <input type="description" name="description" class="form-control" value="<?php echo ($id) ? $rowEdit['description'] : '' ?>" required>
                </div>
                <div class="form-group mb-3">   
                            <label for="image" class="form-label">Gambar</label>
                            <br>
                            <small class="text-danger">- Isi Image jika ingin mengubah image</small>
                            <br>
                            <small class="text-danger">- Gambar harus landscape dan berukuran 1920 x 1088</small>
                            <br>
                            <small class="text-danger">- Format yang diperbolehkan: PNG, JPG, JPEG, WEBP</small>
                            <input type="file" class="form-control mt-3 mb-3" id="image" name="image" placeholder="Masukkan Image Anda">
                            <img class="mt-2" src="uploads/<?php echo isset($rowEdit['image']) ? $rowEdit['image'] : '' ?>" alt="" width="100">
                        </div>
                <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
                <a href="?page=portofolio" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>