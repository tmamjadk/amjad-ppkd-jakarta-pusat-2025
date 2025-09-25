<?php
echo "hallo guyss";
echo '<br>';
echo 123;
echo '<br>';
echo true;
echo '<br>';
echo false;

print_r("hallo guysss" . "nama aku kevin");
echo '<br>';
var_dump("testt guyss");

$nama = "kevin";
$address = "di jalan gunuk";

print_r($nama . $address);

echo '<br>';

$nilai = 70;

// jika nilai kebih dari atau sama dengan 80, maka A

function delapanPuluh($nilai)
{
    if ($nilai >= 80) {
        echo 'A';
    } else {
        echo 'belum A';
    }
}

echo delapanPuluh($nilai);

echo '<br>';
echo '<br>';
echo '<br>';


// belajar switch 

$hari = "senin";

switch ($hari) {
    case "Senin":
        echo "weekday";
        break;
    case "selasa":
        echo "weekday";
        break;
    case "rabu":
        echo "weekday";
        break;
    case "kamis":
        echo "weekday";
        break;
    case "jumat":
        echo "weekday";
        break;
    case "sabtu":
        echo "weekend";
        break;
    case "minggu":
        echo "weekend";
        break;
    default:
        echo "Weekend or Weekday";
}


echo '<br>';
echo '<br>';
echo '<br>';

$makanan = ['nasi uduk', 'nasi goreng', 'spageti'];

var_dump($makanan[0]);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table border="1" cellpading="10" cellspacing="5">
        <?php for ($i = 0; $i < 5; $i++) :
        ?>
            <tr>
                <?php for ($j = 0; $j < 5; $j++) {
                    echo "<td>$i, $j</td>";
                } ?>
            </tr>
        <?php endfor; ?>
    </table>
</body>

</html>