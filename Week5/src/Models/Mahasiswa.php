<?php
namespace App\Models;

use App\Models\Person;

class Mahasiswa extends Person {
    private string $nim;
    private string $jurusan;

    public function __construct(string $id, string $nama, string $nim, string $jurusan) {
        parent::__construct($id, $nama);
        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    public function getRole(): string { 
        return 'Mahasiswa'; 
    }

    public function deskripsi(): string {
        return $this->nim . ' - ' . $this->getNama() . ' (' . $this->jurusan . ')';
    }

    public function getNim(): string {
        return $this->nim;
    }

    public function getJurusan(): string {
        return $this->jurusan;
    }
}

class AsistenDosen extends Mahasiswa implements \App\Models\CanAssist {
    private string $mataKuliahDiampu;
    
    public function __construct(string $id, string $nama, string $nim, string $jurusan, string $mataKuliahDiampu) {
        parent::__construct($id, $nama, $nim, $jurusan);
        $this->mataKuliahDiampu = $mataKuliahDiampu;
    }
    
    public function assist(string $dosen): string {
        return $this->getNama() . " membantu " . $dosen . " mengajar " . $this->mataKuliahDiampu;
    }
    
    public function getRole(): string {
        return 'Asisten Dosen';
    }
    
    public function deskripsi(): string {
        return $this->getNim() . ' - ' . $this->getNama() . ' (Asisten ' . $this->mataKuliahDiampu . ')';
    }
    
    public function getMataKuliahDiampu(): string {
        return $this->mataKuliahDiampu;
    }
}