<?php
include "Mahasiswa.php";
include "MataKuliah.php";

$mahasiswa_1 = new Mahasiswa();
$matkul_1 = new MataKuliah();
$matkul_2 = new MataKuliah();

$matkul_1->setData('MK001', 'Pemrograman Web Lanjut', 3);
$matkul_2->setData('MK002', 'Basis Data', 3);

$mahasiswa_1->setData('A11.2021.00001', 'Budi Santoso', 'Teknik Informatika', '2000-05-10');

echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";