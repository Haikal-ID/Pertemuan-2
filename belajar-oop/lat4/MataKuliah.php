<?php
class MataKuliah
{
    private $kode;
    private $nama;
    private $sks;

    function setData($kode, $nama, $sks)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->sks = $sks;
    }

    function getData()
    {
        echo "Kode MK: " . $this->kode . "<br>";
        echo "Nama MK: " . $this->nama . "<br>";
        echo "SKS: " . $this->sks . "<br>";
    }
}