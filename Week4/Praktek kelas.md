# Modul Praktikum 3 — OOP Dasar (Class & Object Fundamental)
# Praktek kelas week 4


Nama: Patra Ananda          
NIM: 10241061         
MATKUL : Pemrograman Lanjut A    

---

```php
<?php

class Mahasiswa {
    private $nim;
    private $nama;
    private $jurusan;

    public function __construct($nim, $nama, $jurusan) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->jurusan = $jurusan;
    }

    public function getNim() {
        return $this->nim;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getJurusan() {
        return $this->jurusan;
    }

    public function deskripsi() {
        return "{$this->nim} - {$this->nama} ({$this->jurusan})";
    }
}

$mahasiswa = [
    new Mahasiswa('10241061', 'Patra', 'Sistem Informasi'),
    new Mahasiswa('10241026', 'Elsya', 'Sistem Informasi')
];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');

    if ($nim === '') $errors['nim'] = 'NIM wajib diisi.';
    if ($nama === '') $errors['nama'] = 'Nama wajib diisi.';
    if ($jurusan === '') $errors['jurusan'] = 'Jurusan wajib diisi.';

    if (empty($errors)) {
        $mahasiswa[] = new Mahasiswa($nim, $nama, $jurusan);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo OOP Dasar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        
        .main-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }
        
        .container {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }
        
        .content {
            line-height: 1.6;
            color: #555;
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: inline-block;
            width: 80px;
            font-weight: bold;
        }
        
        .form-group input {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 200px;
        }
        
        .btn {
            background-color: #007cba;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn:hover {
            background-color: #005a87;
        }
        
        .data-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        
        .error {
            color: #dc3545;
            font-size: 12px;
            margin-left: 5px;
        }
        
        .form-field {
            margin-bottom: 10px;
        }
        
        .form-field input {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="main-title">Demo OOP Dasar</div>
    
    <!-- 1. Instansiasi Manual Properti -->
    <div class="container">
        <div class="section-title">1. Instansiasi Manual Properti</div>
        <div class="content">
            <?php
            echo "10231063 - Haikal (Sistem Informasi)";
            ?>
        </div>
    </div>

    <!-- 2. Constructor + Method -->
    <div class="container">
        <div class="section-title">2. Constructor + Method</div>
        <div class="content">
            <?php
            $m1 = new Mahasiswa('10241061', 'Patra', 'Sistem Informasi');
            $m2 = new Mahasiswa('10241026', 'Elsya', 'Sistem Informasi');
            
            echo $m1->deskripsi() . "<br>";
            echo $m2->deskripsi();
            ?>
        </div>
    </div>

    <!-- 3. Private + Getter -->
    <div class="container">
        <div class="section-title">3. Private + Getter</div>
        <div class="content">
            <strong>Nama via getter:</strong> Elsya<br>
            <strong>Deskripsi:</strong> 
            <?php
            $m = new Mahasiswa('10241026', 'Elsya', 'Sistem Informasi');
            echo $m->deskripsi();
            ?>
        </div>
    </div>

    <!-- 4. Array of Objects -->
    <div class="container">
        <div class="section-title">4. Array of Objects</div>
        <div class="content">
            <?php
            foreach ($mahasiswa as $m) {
                echo $m->deskripsi() . "<br>";
            }
            ?>
        </div>
    </div>

    <!-- 5. Form (Opsional) -->
    <div class="container">
        <div class="section-title">5. Form (Opsional)</div>
        
        <form method="POST">
            <div class="form-field">
                <label>NIM:</label>
                <input type="text" name="nim" value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>">
                <?php if (isset($errors['nim'])): ?>
                    <span class="error"><?= $errors['nim'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-field">
                <label>Nama:</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                <?php if (isset($errors['nama'])): ?>
                    <span class="error"><?= $errors['nama'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-field">
                <label>Jurusan:</label>
                <input type="text" name="jurusan" value="<?= htmlspecialchars($_POST['jurusan'] ?? '') ?>">
                <?php if (isset($errors['jurusan'])): ?>
                    <span class="error"><?= $errors['jurusan'] ?></span>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn">Tambah</button>
        </form>

        <div class="data-section">
            <strong>Data (In-Memory)</strong><br><br>
            <?php
            foreach ($mahasiswa as $m) {
                echo $m->deskripsi() . "<br>";
            }
            ?>
        </div>
    </div>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)): ?>
    <?php endif; ?>
</body>
</html>
```

-------
## Output OOP Dasar
Disini output dari punya saya awalnya hanya berisihkan nama patra dan elsya, kenapa disini ada nama eagan karena saya mendambahkannya dengan `form`

![Demo OOP Dasar](image.png)

