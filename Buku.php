<?php
class Buku
{
    private $kode;
    private $judul;
    private $penulis;
    private $status = "Tersedia";
 
    public function __construct($kode, $judul, $penulis)
    {
        $this->kode = $kode;
        $this->judul = $judul;
        $this->penulis = $penulis;
    }
 
    public function getKode()    { return $this->kode; }
    public function getJudul()   { return $this->judul; }
    public function getPenulis() { return $this->penulis; }
    public function getStatus()  { return $this->status; }
 
    public function ubahStatus()
    {
        if ($this->status == "Tersedia") {
            $this->status = "Dipinjam";
        } else {
            $this->status = "Tersedia";
        }
    }
}

