

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <label for="">Nilai</label>
        <input type="text" name="nilai" placeholder="Masukkan nama">
        <br>
        <button type="submit">Simpan</button>
    </form>
    <?php
    if (isset($_POST['nilai'])) {
        $value = $_POST['nilai'];
        if ($value >= 90 && $value <= 100) {
            echo "nilai anda " . $value . "<br>";
            echo "Nilai A";
        } elseif ($value >= 80 && $value <= 89) {
            echo "nilai anda " . $value . "<br>";
            echo "Nilai B";
        } elseif ($value >= 70 && $value <= 79) {
            echo "nilai anda " . $value . "<br>";
            echo "nilai C";
        } elseif ($value >= 60 && $value <= 69) {
            echo "nilai anda " . $value . "<br>";
            echo "nilai D";
        } elseif ($value > 0 && $value <= 59) {
            echo "nilai anda " . $value . "<br>";
            echo "nilai E";
        } else {
            echo "tidak lulus";
        }
    }
    ?>
    <!-- 
    buat program sederhana dengan satu buat inputn bernama nilai 
    jika nilai 90 sampai 100 maka gradenya adalah A
    jika nilai 80 sampai 89 maka gradenya adalah B
    jika nilai 70 sampai 79 maka gradenya adalah C
    jika nilai 60 sampai 69 maka gradenya adalah D
    jika nilai 0 sampai 59 maka gradenya adalah E

    output:
    Nilai anda 100
    grade anda A
    -->
</body>

</html>