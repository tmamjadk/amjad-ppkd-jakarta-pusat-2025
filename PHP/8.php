<!-- operator logika
AND, &&, OK, !! 
-->
<form action="" method="post">
<label for="">Nilai</label>
<input type="number" name="nilai">
<br>
<form action="" method="post">
<label for="">Username</label>
<input type="text" name="username">
<br>
<form action="" method="post">
<label for="">Password</label>
<input type="password" name="password">
<br>
<button type="submit">Simpan</button>
</form>

<?php
// // iseet: tidak kosong, empty: kosong
// // isset: kosong, !empty: tidak kosong
$ext_username = "admin";
$ext_password = "admin";
if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
if ($username == $ext_username and $password == $ext_password) {
    echo "Login berhasil";
 } else {
    echo "Login gagal";
 } 
}
else {
    $nilai = "";
}


?>