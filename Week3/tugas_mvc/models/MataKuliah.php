<?php

class MataKuliah {
    public $kode;
    public $nama;
    public $sks;

    public function __construct($kode, $nama, $sks) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->sks = $sks;
    }    

}