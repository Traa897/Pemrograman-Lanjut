# Modul Praktikum 2 — OOP, Class, Form & Validasi

Nama : Patra Ananda    
Nim : 10241061     
Matkul : Praktikum Pemrograman Lanjut A


---

## I. Tujuan Praktikum

- Mahasiswa memahami konsep dasar OOP (Class, Object, Properti, Method).
- Mahasiswa mampu membuat struktur proyek yang terorganisir.
- Mahasiswa mampu membuat Class sederhana.
- Mahasiswa mampu melakukan validasi dasar pada input form.

---

## II. Dasar Teori (Ringkas)

- OOP mengorganisir kode dalam objek (properti + method) yang dibuat dari cetak biru bernama Class.
- Form HTML mengumpulkan input pengguna. Data dikirim ke server
- Validasi input (mis. wajib isi, format) mencegah data tidak valid masuk ke proses selanjutnya.

---

## III. Langkah-Langkah Praktikum

Buat folder di htdocs xampp, lalu buat folder bernama ```week2``` yang berisi beberapa folder untuk membuat website berbasis php, html css dan langkah langkahnya sebagai berikut.

### A. Buat Struktur Proyek

Buat struktur direktori berikut:

```
Week2/
├─ index.php
├─ controllers/
│  └─ mahasiswa_controller.php
├─ models/
│  └─ Mahasiswa.php
└─ views/
   └─ mahasiswa_view.php
```

### B. Buat Class Mahasiswa (`models/Mahasiswa.php`)

```php
<?php
class Mahasiswa {
    public $nim;
    public $nama;
    public $jurusan;
}
```

### C. Buat View Tabel & Form (`views/mahasiswa.view.php`)

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa ITK</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 900px; 
            margin: 24px auto; 
        }

        table { 
            border-collapse: collapse; 
            width: 100%; 
            margin-bottom: 20px; 
        }

        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
        }

        th { 
            background: #f5f5f5; 
            text-align: left; 
        }

        .error { 
            color: red; 
            font-style: italic; 
            margin: 4px 0 8px; 
        }

        form > div { 
            margin-bottom: 12px; 
        }

        input[type="text"] { 
            width: 100%; 
            padding: 8px; 
            box-sizing: border-box; 
        }

button[type="submit"] {
    padding: 8px 14px;
    cursor: pointer;
    background-color: blue; 
    color: white;           
    border: none;
    border-radius: 4px;
}

button[type="submit"]:hover {
    background-color: darkblue; 
}   


    </style>
</head>
<body>
    <h1>Data Mahasiswa</h1>

    <table>
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($mahasiswa)) : ?>
                <?php foreach ($mahasiswa as $mhs) : ?>
                    <tr>
                        <td><?= htmlspecialchars($mhs['nim']) ?></td>
                        <td><?= htmlspecialchars($mhs['nama']) ?></td>
                        <td><?= htmlspecialchars($mhs['jurusan']) ?></td>

                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr><td colspan="3">Tidak ada data mahasiswa.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>Tambah Mahasiswa Baru</h2>
    <form method="POST">
        <div>
            <label>NIM</label>
            <input type="text" name="nim" value="<?= isset($_POST['nim']) ? htmlspecialchars($_POST['nim']) : '' ?>">
            <?php if (isset($errors['nim'])) : ?>
                <p class="error"><?= $errors['nim'] ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label>Nama</label>
            <input type="text" name="nama" value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>">
            <?php if (isset($errors['nama'])) : ?>
                <p class="error"><?= $errors['nama'] ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label>Jurusan</label>
            <input type="text" name="jurusan" value="<?= isset($_POST['jurusan']) ? htmlspecialchars($_POST['jurusan']) : '' ?>">
            <?php if (isset($errors['jurusan'])) : ?>
                <p class="error"><?= $errors['jurusan'] ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
            
```

### D. Buat Controller (`controllers/mahasiswa_controller.php`)

```php
<?php

$mahasiswa = [
    ["nim" => 10241061, "nama" => "Patra", "jurusan" => "Informatika"],
    ["nim" => 10241062, "nama" => "Iksan", "jurusan" => "Sistem Informasi"],
];

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $jurusan = trim($_POST['jurusan']);

    if ($nim === '') {
        $errors['nim'] = "NIM wajib diisi.";
    }

    if ($nama === '') {
        $errors['nama'] = "Nama wajib diisi.";
    }
    
    if ($jurusan === '') {
        $errors['jurusan'] = "Jurusan wajib diisi.";
    }

    if (empty($errors)) {
        $mahasiswa[] = [
            'nim' => $nim,
            'nama' => $nama,
            'jurusan' => $jurusan,
        ];
    }
}

require __DIR__ . '/../views/mahasiswa_view.php';

            
```

### E. Buat Titik Masuk (`index.php`)

```php
<?php
require __DIR__ . '/controllers/mahasiswa_controller.php';
```

### F. Menjalankan Aplikasi

- Jalankan Apache (XAMPP).
- Akses di browser: `http:\PL\Prak PL\Week2\index.php`.
- Coba submit form dalam keadaan kosong (harus muncul pesan error). Isi dengan benar (data baru muncul di tabel, sementara di memori).
  
  ketika input dalam kondisi pesan kosong : 
  ![text error](image.png)
---

## V. Checklist Keberhasilan

- [ ] Struktur folder `controllers/`, `models/`, `views/` dan `index.php` dibuat di `Week2/`.
- [ ] Kelas `Mahasiswa` terdefinisi di `models/Mahasiswa.php`.
- [ ] Halaman menampilkan tabel data awal.
- [ ] Form dapat mengirim data via POST dan menampilkan error jika input kosong.
- [ ] Data valid akan tampil pada tabel setelah submit.

---

## VI. Troubleshooting Singkat

- Halaman putih/teks PHP mentah: pastikan mengakses via `http://localhost/...`, bukan buka file langsung.
- Include path error: gunakan `__DIR__` seperti pada contoh untuk path relatif yang aman.
- Perubahan tidak terlihat: simpan file, CTRL+F5 untuk hard refresh.
- Karakter spesial tampil aneh: gunakan `htmlspecialchars()` saat echo nilai dari input.
