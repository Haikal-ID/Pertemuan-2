<?php
include "Mahasiswa.php";
include "MahasiswaTransfer.php";
include "MataKuliah.php";

$daftarNilai = [
    '1' => ['sks' => 2, 'nilai' => 'A'],
    '2' => ['sks' => 4, 'nilai' => 'A'],
    '3' => ['sks' => 3, 'nilai' => 'B'],
];

$mahasiswa_1 = new MahasiswaTransfer($daftarNilai);
$mahasiswa_1->setData('B11.2019.00001', 'Ahmad Transfer', 'Teknik Informatika', '1998-05-10');

echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";

$mahasiswa_2 = new Mahasiswa();
$mahasiswa_2->setData('A11.2021.00002', 'Siti Reguler', 'Sistem Informasi', '2001-03-15');

echo "<pre>";
print_r($mahasiswa_2->getData());
echo "</pre>";