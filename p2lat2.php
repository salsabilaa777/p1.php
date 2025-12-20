<?php
function luasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}


$panjang = 20;
$lebar = 15;
$luas = luasPersegiPanjang($panjang, $lebar);

echo "Panjang: $panjang<br>";
echo "Lebar: $lebar<br>";
echo "Luas: $luas";
?>