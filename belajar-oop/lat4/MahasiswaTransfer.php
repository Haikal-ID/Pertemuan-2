<?php
class MahasiswaTransfer extends Mahasiswa
{
    private $daftarNilai;
    private $ipk = 0;
    private $ttlSks = 0;
    private $ttlBobot = 0;
    private $bobot = ['A' => 4, 'B' => 3, 'C' => 2];

    function __construct($daftarNilai)
    {
        $this->daftarNilai = $daftarNilai;
        $this->getIPK();
        $this->status = 'Tidak Aktif';
    }

    function getIPK()
    {
        if (!empty($this->daftarNilai)) {
            foreach ($this->daftarNilai as $data) {
                $this->ttlSks += $data['sks'];
                $this->ttlBobot += $data['sks'] * $this->bobot[$data['nilai']];
            }
            $this->ipk = $this->ttlBobot / $this->ttlSks;
        }
        return $this->ipk;
    }

    function getData()
    {
        return array_merge(parent::getData(), [
            'daftarNilai' => $this->daftarNilai,
            'ipk' => number_format($this->ipk, 2),
        ]);
    }
}