<?php
$bilangan1 = true;
$bilangan2 = false;

$dan = $bilangan1 && $bilangan2;
$atau = $bilangan1 || $bilangan2;
$tidak = !$bilangan1;

echo "Dan: " . ($dan ? "Benar" : "Salah") . "<br>";
echo "Atau: " . ($atau ? "Benar" : "Salah") . "<br>";
echo "Tidak: " . ($tidak ? "Benar" : "Salah") . "<br>";
