<?php
function callName($name = "Default")
{


    return "Nama saya adalah : " . $name . "<br>";
}
echo callName("Default");
echo callName("Amjad");
echo callName("Bambang");

function rumusPersegiPanjang($panjang, $lebar){
    return "Luas : " . $panjang * $lebar . "<br>";
}

echo rumusPersegiPanjang(5, 3); //15

// arrray sebuah tipe data,
//boolean, string, number /integer, float

// $nama= "Amjad, bambang";
// echo $nama;

// array index
$tas_buah = ["Semangka, Nanas, Jeruk"];
$tas_buah[] = "Pisang";
$tas_buah[] = "Melon";
print_r($tas_buah);
foreach ($tas_buah as $key => $val) {
    echo "index dari" . $val . " adalah " . $key . "<br>";
}

// array associative : array dengan indeks berupa string
$keranjang = [
    'buah' => 'Nanas',
    'sayuran' => 'Bayem'
];
echo $keranjang['buah'];
echo "<br>";
echo $keranjang['sayuran'];

?>
