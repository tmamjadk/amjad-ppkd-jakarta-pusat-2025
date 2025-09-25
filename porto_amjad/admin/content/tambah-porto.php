<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $link_demo = $_POST['link_demo'];

    // upload gambar
    $gambar = null;
    if (isset($_FILES['gambar']['name']) && $_FILES['gambar']['name'] != '') {
        $gambar = time() . "_" . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $gambar);
    }

    $query = "INSERT INTO portofolio (judul, deskripsi, gambar, link_demo) 
              VALUES ('$judul','$deskripsi','$gambar','$link_demo')";
    mysqli_query($koneksi, $query);

    header("Location: ?page=portofolio");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Portofolio</title>
</head>

<body>
    <h2>Tambah Portofolio</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Judul</label><br>
        <input type="text" name="judul" required><br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" required></textarea><br><br>

        <label>Gambar</label><br>
        <input type="file" name="gambar"><br><br>

        <label>Link Demo</label><br>
        <input type="text" name="link_demo"><br><br>

        <button type="submit" name="submit">Simpan</button>
    </form>
</body>

</html>