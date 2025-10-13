<?php
$bilangan1 = 10;
$bilangan2 = 5;

$lebih_besar = $bilangan1 > $bilangan2;
$lebih_kecil = $bilangan1 < $bilangan2;
$lebih_besar_sama_dengan = $bilangan1 >= $bilangan2;
$lebih_kecil_sama_dengan = $bilangan1 <= $bilangan2;
$sama_dengan = $bilangan1 == $bilangan2;
$tidak_sama_dengan = $bilangan1 != $bilangan2;

echo "Lebih Besar: " . ($lebih_besar ? "Benar" : "Salah") . "<br>";
echo "Lebih Kecil: " . ($lebih_kecil ? "Benar" : "Salah") . "<br>";
echo "Lebih Besar Sama Dengan: " . ($lebih_besar_sama_dengan ? "Benar" : "Salah") . "<br>";
echo "Lebih Kecil Sama Dengan: " . ($lebih_kecil_sama_dengan ? "Benar" : "Salah") . "<br>";
echo "Sama Dengan: " . ($sama_dengan ? "Benar" : "Salah") . "<br>";
echo "Tidak Sama Dengan: " . ($tidak_sama_dengan ? "Benar" : "Salah") . "<br>";
