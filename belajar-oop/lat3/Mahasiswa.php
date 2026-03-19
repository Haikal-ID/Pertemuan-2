<?php
class Mahasiswa
{
    private $nim;
    public $nama;
    private $programStudi;
    private $tglLahir;
    private $status;
    private $umur;

    function __construct()
    {
        $this->status = "Aktif";
    }

    function setData($nim, $nama, $programStudi, $tglLahir)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
        $this->tglLahir = $tglLahir;
        $this->setUmur();
    }

    function setUmur()
    {
        $this->umur = date('Y') - substr($this->tglLahir, 0, 4);
    }

    function getData()
    {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'programStudi' => $this->programStudi,
            'tglLahir' => $this->tglLahir,
            'umur' => $this->umur,
            'status' => $this->status,
        ];
    }
}
