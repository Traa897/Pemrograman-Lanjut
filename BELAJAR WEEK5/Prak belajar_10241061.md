### YANG DIPELAJARI PAS PRAKTIKUM 

NAMA : Patra Ananda  
NIM :  10241061

---

## III. Struktur Folder (Disarankan)

```
Week4/
├─ Week4.md
└─ src/
   ├─ Core/
   │  └─ Autoloader.php
   ├─ Models/
   │  ├─ Person.php
   │  └─ Mahasiswa.php
   ├─ Traits/
   │  └─ CanIntroduce.php
   ├─ Interfaces/
   │  └─ HasIdentity.php
   └─ index.php
```

---

## IV. Langkah Implementasi

### 1. Autoloader Sederhana (`Core/Autoloader.php`)

```php
<?php
namespace App\Core;

class Autoloader {
    public static function register() {
        spl_autoload_register(function ($class) {
           
            $class = str_replace('App\\', '', $class);
            
            $class = str_replace('\\', '/', $class);
            
        
            $file = __DIR__ . '/../' . $class . '.php';
            
            if (file_exists($file)) {
                require_once $file;
                return true;
            }
            
            return false;
        });
    }
}
Autoloader::register();
```

### 2. Interface (`Interfaces/HasIdentity.php`)

```php
<?php
namespace App\Interfaces;
interface HasIdentity {
    public function getId(): string;
}
```

### 3. Trait (`Traits/CanIntroduce.php`)

```php
<?php
namespace App\Traits;
trait CanIntroduce {
    public function introduce(): string {
        return "Halo, saya " . ($this->nama ?? 'Anonim');
    }
}
```

### 4. Abstract Class & Inheritance (`Models/Person.php`)

```php
<?php
namespace App\Models;
use App\Interfaces\HasIdentity;
use App\Traits\CanIntroduce;

abstract class Person implements HasIdentity {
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

    public function getId(): string { return $this->id; }
    public function getNama(): string { return $this->nama; }

    public static function getJumlah(): int { return static::$jumlah; }
}
```

### 5. Class Turunan (`Models/Mahasiswa.php`)

```php
<?php
namespace App\Models;
class Mahasiswa extends Person {
    private string $nim;
    private string $jurusan;

    public function __construct(string $id, string $nama, string $nim, string $jurusan) {
        parent::__construct($id, $nama); 
        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    public function getRole(): string { return 'Mahasiswa'; }

    public function deskripsi(): string {
        return $this->nim . ' - ' . $this->getNama() . ' (' . $this->jurusan . ')';
    }
}
```

### 6. Index / Demo (`src/index.php`)

```php
<?php

use App\Models\Mahasiswa;
use App\Models\Person;

if (file_exists('src/Core/Autoloader.php')) {
    require_once 'src/Core/Autoloader.php';
} else {
    die('<h1>Error: Autoloader not found!</h1><p>Please check if src/Core/Autoloader.php exists.</p>');
}

$data_mahasiswa = [
    [
        'id' => '1',
        'nama' => 'Patra Ananda',
        'nim' => '10241061',
        'jurusan' => 'Sistem Informasi'
    ],
    [
        'id' => '2',
        'nama' => 'Elsya Nur A.H',
        'nim' => '10241026',
        'jurusan' => 'Sistem Informasi'
    ],
    [
        'id' => '3',
        'nama' => 'CIKO',
        'nim' => '10241017',
        'jurusan' => 'tekniK Hitam'
    ],
];

$mahasiswas = [];

foreach ($data_mahasiswa as $data) {
    $mahasiswas[] = new Mahasiswa(
        $data['id'],
        $data['nama'],
        $data['nim'],
        $data['jurusan']
    );
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo OOP Lanjutan</title>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h1>Demo OOP Lanjutan</h1>

    <h2>Total Instance Person: <?php echo Person::getJumlah(); ?></h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Introduce()</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($mahasiswas as $key => $mahasiswa) :
            ?>
                <tr>
                    <td><?php echo $mahasiswa->getId(); ?></td>
                    <td><?php echo $data_mahasiswa[$key]['nim']; ?></td>
                    <td><?php echo $mahasiswa->getNama(); ?></td>
                    <td><?php echo $mahasiswa->getRole(); ?></td>
                    <td><?php echo $mahasiswa->deskripsi(); ?></td>
                    <td><?php echo $mahasiswa->introduce(); ?></td>
                  
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>TOTAL: <?php echo Person::getJumlah(); ?></p>

</body>
</html>
```
----

### OUTPUT 
![1](image.png)

## VII. Checklist

- [ ] Autoloader bekerja (tidak banyak require manual).
- [ ] Interface `HasIdentity` diimplementasi.
- [ ] Trait `CanIntroduce` berfungsi.
- [ ] Abstract class `Person` tidak di-instansiasi langsung.
- [ ] Class turunan override / implement method abstract.
- [ ] Static counter bertambah sesuai instance.
- [ ] Tugas Dosen + HasContact + CanTeach selesai.

---

## VIII. Troubleshooting

- Class not found → cek namespace & path; pastikan autoloader memetakan benar.
- Trait error → pastikan `use TraitName;` di dalam class.
- Cannot instantiate abstract class → memang tidak boleh, instansiasi class turunan.
- Interface method belum diimplementasi → pastikan semua method interface ada di class.
- Static counter tidak naik → cek apakah increment di constructor.

---

## IX. Arah Minggu Depan

Integrasi konsep OOP dengan penyimpanan data (database) atau pattern lanjutan.
