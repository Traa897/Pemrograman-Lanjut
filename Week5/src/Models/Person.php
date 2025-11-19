<?php
namespace App\Models;

use App\Interfaces\HasIdentity;
use App\Traits\CanIntroduce;

interface HasContact {
    public function getEmail(): string;
}

interface CanAssist {
    public function assist(string $dosen): string;
}

trait CanTeach {
    public function teach(string $mataKuliah): string {
        return $this->getNama() . " sedang mengajar mata kuliah " . $mataKuliah;
    }
}

abstract class Person implements HasIdentity, HasContact {
    use CanIntroduce;

    protected string $nama;
    protected string $id;
    protected static int $jumlah = 0;

    public function __construct(string $id, string $nama) {
        $this->id = $id;
        $this->nama = $nama;
        static::$jumlah++;
    }

    abstract public function getRole(): string;
    abstract public function deskripsi(): string;
    
    public function getId(): string { 
        return $this->id; 
    }
    
    public function getNama(): string { 
        return $this->nama; 
    }

    public function getEmail(): string {
        $cleanName = preg_replace('/[^a-zA-Z\s]/', '', $this->nama);
        $email = strtolower(str_replace(' ', '.', $cleanName)) . '@kampus.ac.id';
        return $email;
    }

    public static function getJumlah(): int { 
        return static::$jumlah; 
    }
}

class Dosen extends Person {
    use CanTeach;
    
    private string $nidn;
    private string $keahlian;

    public function __construct(string $id, string $nama, string $nidn, string $keahlian) {
        parent::__construct($id, $nama);
        $this->nidn = $nidn;
        $this->keahlian = $keahlian;
    }

    public function getRole(): string { 
        return 'Dosen'; 
    }

    public function deskripsi(): string {
        return $this->nidn . ' - ' . $this->getNama() . ' (' . $this->keahlian . ')';
    }

    public function getNidn(): string {
        return $this->nidn;
    }

    public function getKeahlian(): string {
        return $this->keahlian;
    }
}