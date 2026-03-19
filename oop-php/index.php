<?php
include "Mahasiswa.php";

$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');
print_r($mahasiswaTI->getData());

echo "<br><br>";

$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2000.00001', 'Junior', 'Sistem Informasi');
print_r($mahasiswaSI->getData());

echo "<br><br>";

$mahasiswaDKV = new Mahasiswa();
$mahasiswaDKV->setData('A14.2000.00001', 'Budi', 'Desain Komunikasi Visual');
print_r($mahasiswaDKV->getData());

echo "<br><br>";

$mahasiswaTI->displayData();
$mahasiswaSI->displayData();
$mahasiswaDKV->displayData();