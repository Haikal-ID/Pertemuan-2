<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;
    private $status;

    function setData($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
        $this->status = "Aktif";
    }

    function getData()
    {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br>";
        echo "Status: " . $this->status . "<br>";
    }
}