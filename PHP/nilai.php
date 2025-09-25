<?php
// $_POST, $_GET, $_REQUEST, $_SESSION
// >, <, >==, == , ===, !=
?>
<form action="" method="post">
    <label for="">Nilai</label>
    <input type="text" name="nilai" placeholder="Masukan Nilai anda">
    <br>
    <button type="submit">Simpan</button>
</form>


<?php

if (isset($_POST['nilai'])) { // memasuki nama
    $nilai = $_POST['nilai']; // mengambil variable nama yg di input
    echo "<h3>Nilai anda : $nilai </h3>";
}
switch (true) {
    case ($nilai >= 90 && $nilai <= 100):
        echo "Grade: A";
        break;
    case ($nilai >= 80 && $nilai < 90):
        echo "Grade: B";
        break;
    case ($nilai >= 70 && $nilai < 80):
        echo "Grade: C";
        break;
    case ($nilai >= 60 && $nilai < 70):
        echo "Grade: D";
        break;
    case ($nilai >= 0 && $nilai < 60):
        echo "Grade: E";
        break;
    default:
        echo "Nilai tidak valid!";
        break;
}
?>