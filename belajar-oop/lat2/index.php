<?php
include "Mahasiswa.php";
include "MataKuliah.php";

$mahasiswa_1 = new Mahasiswa();
$mahasiswa_1->setData('A11.2021.00001', 'Budi Santoso', 'Teknik Informatika');

echo "<h3>Data Mahasiswa via getData()</h3>";
$mahasiswa_1->getData();

echo "<hr>";

echo "<h3>Akses Langsung</h3>";
echo "Nama: " . $mahasiswa_1->nama . "<br>";
echo "NIM: " . $mahasiswa_1->nim . "<br>";

$mk_1 = new MataKuliah();
$mk_1->setData('MK001', 'Pemrograman Web Lanjut', 3);
echo "<h3>Mata Kuliah 1</h3>";
$mk_1->getData();

$mk_2 = new MataKuliah();
$mk_2->setData('MK002', 'Basis Data', 3);
echo "<h3>Mata Kuliah 2</h3>";
$mk_2->getData();