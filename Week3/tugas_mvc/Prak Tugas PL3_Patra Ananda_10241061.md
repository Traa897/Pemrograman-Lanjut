# Modul Praktikum 2 — OOP, Class, Form & Validasi

NAMA : Patra Ananda          
NIM : 10241061           
Mata Kuliah : Pemrograman Lanjut A

---

## I. Tujuan Praktikum

- Mahasiswa memahami konsep dasar OOP (Class, Object, Properti, Method).
- Mahasiswa mampu membuat struktur proyek yang terorganisir.
- Mahasiswa mampu membuat Class sederhana.
- Mahasiswa mampu membuat form HTML dan menangani inputnya (`$_POST`).
- Mahasiswa mampu melakukan validasi dasar pada input form.

---

## II. Dasar Teori (Ringkas)

- OOP mengorganisir kode dalam objek (properti + method) yang dibuat dari cetak biru bernama Class.
- Form HTML mengumpulkan input pengguna. Data dikirim ke server (umumnya `POST`) dan dibaca di PHP via `$_POST`.
- Validasi input (mis. wajib isi, format) mencegah data tidak valid masuk ke proses selanjutnya.

---

## III. Langkah-Langkah Praktikum

Catatan: Kita menggunakan folder `Week3` `C:\xampp\htdocs\PL\Prak PL\Week3\tugas_mvc`.

### **A. Buat Struktur Proyek.**

Buat struktur direktori berikut:

```
Week3/tugas_mvc/
├─ index.php
├─ controllers/
│  └─ mk_controller.php
├─ models/
│  └─ MataKuliah.php
└─ views/
   └─ mk_view.php
```

---


### **B. Buat Class Mahasiswa (`models/MataKuliah.php`).**

```php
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
```
-----

### **C. Buat Controller (`contorller/mk_controller.php`).**

```php
<?php
$matakuliah_default = [
    ["kode" => "BDA202", "nama" => "Basis Data A", "sks" => 3, "semester" => 3],
    ["kode" => "PLAF30", "nama" => "Pemrograman Lanjut A", "sks" => 4, "semester" => 3], 
];

$errors = [];
$success_message = '';
$search = $_GET['search'] ?? '';

function resetToDefault() {
    global $matakuliah_default;
    $success_msg = "Data mata kuliah berhasil dikembalikan ke awal!";
    $redirect_url = $_SERVER['PHP_SELF'] . '?data=' . urlencode(base64_encode(json_encode($matakuliah_default))) . '&success=' . urlencode($success_msg);
    header("Location: $redirect_url");
    exit;
}

if (isset($_GET['reset']) && $_GET['reset'] === 'default') {
    resetToDefault();
}

$matakuliah = $matakuliah_default;

if (isset($_GET['data']) && !empty($_GET['data'])) {
    $decoded_data = json_decode(base64_decode($_GET['data']), true);
    if (is_array($decoded_data)) {
        $matakuliah = $decoded_data;
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $existing_data_json = $_POST['existing_data'] ?? '';
    if (!empty($existing_data_json)) {
        $existing_data = json_decode($existing_data_json, true);
        if (is_array($existing_data)) {
            $matakuliah = $existing_data;
        }
    }
    
    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $sks = trim($_POST['sks'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    
    if ($kode == '') {
        $errors['kode'] = "Kode wajib diisi.";
    } elseif (!preg_match('/^[A-Z]{2,6}\d{2,4}$/', $kode)) {
        $errors['kode'] = " wajib, pola huruf kapital diikuti angka (contoh: IF101, TI202)";
    } else {
        foreach ($matakuliah as $mk) {
            if (strtoupper($mk['kode']) === strtoupper($kode)) {
                $errors['kode'] = "Kode mata kuliah sudah ada.";
                break;
            }
        }
    }
    
    if ($nama == '') {
        $errors['nama'] = "Nama wajib diisi.";
    } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors['nama'] = "wajib, panjang 3–50 karakter.";
    }
    
    if ($sks == '') {
        $errors['sks'] = "SKS wajib diisi 1-6.";
    } elseif (!is_numeric($sks) || intval($sks) < 1 || intval($sks) > 6) {
        $errors['sks'] = "wajib, bilangan bulat 1–6.";
    }
    
    if ($semester == '') {
        $errors['semester'] = "Semester wajib diisi.";
    } elseif (!is_numeric($semester) || intval($semester) < 1 || intval($semester) > 8) {
        $errors['semester'] = "Semester harus berupa bilangan bulat antara 1-8.";
    }
    
    if (empty($errors)) {
        $matakuliah_baru = [
            'kode' => strtoupper($kode), 
            'nama' => $nama,
            'sks' => intval($sks), 
            'semester' => intval($semester), 
        ];
        
        $matakuliah[] = $matakuliah_baru;
        $success_message = "Data mata kuliah berhasil ditambahkan!";
        
        $redirect_url = $_SERVER['PHP_SELF'] . '?data=' . urlencode(base64_encode(json_encode($matakuliah))) . '&success=' . urlencode($success_message);
        if (!empty($search)) {
            $redirect_url .= '&search=' . urlencode($search);
        }
        
        header("Location: $redirect_url");
        exit;
    }
}

if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $delete_kode = $_GET['delete'];

    if (isset($_GET['current_data']) && !empty($_GET['current_data'])) {
        $current_data = json_decode(base64_decode($_GET['current_data']), true);
        if (is_array($current_data)) {
            $matakuliah = $current_data;
        }
    }
    
    $found = false;
    foreach ($matakuliah as $key => $mk) {
        if ($mk['kode'] === $delete_kode) {
            unset($matakuliah[$key]);
            $matakuliah = array_values($matakuliah);
            $success_message = "Data mata kuliah dengan kode '{$delete_kode}' berhasil dihapus!";
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $errors['general'] = "Data mata kuliah dengan kode '{$delete_kode}' tidak ditemukan.";
    }
    
    $redirect_url = $_SERVER['PHP_SELF'] . '?data=' . urlencode(base64_encode(json_encode($matakuliah)));
    
    if (!empty($success_message)) {
        $redirect_url .= '&success=' . urlencode($success_message);
    }
    if (!empty($errors['general'])) {
        $redirect_url .= '&error=' . urlencode($errors['general']);
    }
    if (!empty($search)) {
        $redirect_url .= '&search=' . urlencode($search);
    }
    
    header("Location: $redirect_url");
    exit;
}

if (isset($_GET['success'])) {
    $success_message = urldecode($_GET['success']);
}
if (isset($_GET['error'])) {
    $errors['general'] = urldecode($_GET['error']);
}

$filtered_matakuliah = $matakuliah;
if (!empty($search)) {
    $filtered_matakuliah = array_filter($filtered_matakuliah, function($mk) use ($search) {
        return stripos($mk['nama'], $search) !== false || stripos($mk['kode'], $search) !== false;
    });
}

require __DIR__ . '/../views/mk_view.php';
?>
```

---

### **D. Buat View Tabel & Form (`views/mk_view.php`).**

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mata Kuliah Sistem Informasi</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 1000px; 
            margin: 24px auto; 
            padding: 0 20px;
        }

        table { 
            border-collapse: collapse; 
            width: 100%; 
            margin-bottom: 20px; 
        }

        th, td { 
            border: 1px solid #ddd; 
            padding: 12px 8px; 
            text-align: left;
        }

        th { 
            background: #f5f5f5; 
            font-weight: bold;
        }

        .error { 
            color: red; 
            font-style: italic; 
            margin: 4px 0 8px; 
            font-size: 14px;
        }

        .success {
            color: green;
            font-weight: bold;
            margin: 10px 0;
            padding: 10px;
            background: #e8f5e8;
            border: 1px solid #4caf50;
            border-radius: 4px;
        }

        form > div { 
            margin-bottom: 16px; 
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }

        input[type="text"], select { 
            width: 100%; 
            padding: 10px; 
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        input[type="text"]:focus, select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        button, .btn-link {
            padding: 10px 16px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            margin-right: 8px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background-color: #007bff; 
            color: white;
        }

        .btn-primary:hover {
            background-color: #0056b3; 
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
            font-size: 12px;
            padding: 6px 10px;
        }

        .btn-danger:hover {
            background-color: #05de29ff;
        }

        .btn-search {
            background-color: #082eedff;
            color: white;
        }

        .btn-search:hover {
            background-color: #dc122dff;
        }
/* warna hover yang sangat bagus ga kak*/

        .btn-success {
            background-color: #8ca707ff;
            color: white;
        }

        .btn-success:hover {
            background-color: #ec06d2ff;
        }

        .form-section, .filter-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .filter-section {
            background: #e3f2fd;
        }

        .table-section {
            margin-bottom: 30px;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-header h2 {
            margin: 0;
        }

        .reset-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        h1, h2 {
            color: #333;
        }

        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }

        .no-data .reset-info {
            margin-top: 10px;
            font-size: 14px;
            color: #555;
        }

        .filter-form {
            display: flex;
            gap: 15px;
            align-items: end;
            flex-wrap: wrap;
        }

        .filter-form > div {
            flex: 1;
            min-width: 200px;
        }

        .actions {
            text-align: center;
        }

        .delete-link {
            color: #dc3545;
            text-decoration: none;
        }

        .delete-link:hover {
            text-decoration: underline;
        }

        /* Hidden field styling */
        input[type="hidden"] {
            display: none;
        }

        .stats {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
            border-left: 4px solid #007bff;
        }

        .stats-item {
            margin: 5px 0;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .table-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .reset-section {
                justify-content: center;
            }
        }
    </style>
    <script>
        function confirmDelete(kode, nama) {
            if (confirm(`Apakah Anda yakin ingin menghapus mata kuliah "${nama}" (${kode})?`)) {
                const currentData = <?= json_encode(base64_encode(json_encode($matakuliah))) ?>;
                const currentSearch = '<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>';
                
                let url = `?delete=${kode}&current_data=${currentData}`;
                if (currentSearch) {
                    url += `&search=${encodeURIComponent(currentSearch)}`;
                }
                
                window.location.href = url;
            }
        }

        function confirmReset() {
            if (confirm('Apakah Anda yakin ingin mengembalikan data ke pengaturan awal kawan?')) {
                window.location.href = '?reset=default';
            }
        }
    </script>
</head>
<body>
    <h1>Daftar Mata Kuliah Sistem Informasi</h1>

    <?php if (!empty($success_message)): ?>
        <div class="success"><?= htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (isset($errors['general'])): ?>
        <div class="error"><?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="filter-section">
        <h3>Pencarian</h3>
        <form method="GET" class="filter-form">
            <?php if (isset($_GET['data'])): ?>
                <input type="hidden" name="data" value="<?= htmlspecialchars($_GET['data'], ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
            
            <div>
                <label for="search">Search berdasarkan Nama atau Kode:</label>
                <input 
                    type="text" 
                    id="search"
                    name="search" 
                    value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Ketik nama atau kode mata kuliah..." >
            </div>
            
            <div>
                <button type="submit" class="btn-search">Search</button>
            </div>
        </form>
    </div>


    <div class="table-section">
        <div class="table-header">
            <h2>Daftar Mata Kuliah</h2>
            <div class="reset-section">
                <button type="button" class="btn-success" onclick="confirmReset()">
                Reset ke Default
                </button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>KODE</th>
                    <th>NAMA</th>
                    <th>SKS</th>
                    <th>SEMESTER</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($filtered_matakuliah)): ?>
                    <?php foreach ($filtered_matakuliah as $mk): ?>
                        <tr>
                            <td><?= htmlspecialchars($mk['kode'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($mk['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($mk['sks'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($mk['semester'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="actions">
                                <button 
                                    type="button" 
                                    class="btn-danger" 
                                    onclick="confirmDelete('<?= htmlspecialchars($mk['kode'], ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars($mk['nama'], ENT_QUOTES, 'UTF-8') ?>')"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-data">
                            <?php if (!empty($search)): ?>
                                Tidak ada data yang sesuai dengan pencarian "<strong><?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?></strong>".
                                <div class="reset-info">
                                    <?php if (empty($matakuliah)): ?>
                            
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                Tidak ada data mata kuliah.
                                <div class="reset-info">
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="form-section">
        <h2>Tambah Mata Kuliah</h2>
        <form method="POST" action="">
            <input type="hidden" name="existing_data" value="<?= htmlspecialchars(json_encode($matakuliah), ENT_QUOTES, 'UTF-8') ?>">
            
            <div>
                <label for="kode">KODE</label>
                <input 
                    type="text" 
                    id="kode"
                    name="kode" 
                    value="<?= isset($_POST['kode']) ? htmlspecialchars($_POST['kode'], ENT_QUOTES, 'UTF-8') : '' ?>"
                    placeholder="Contoh: IF101, SI305, ITKE305"
                >
                <?php if (isset($errors['kode'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['kode'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="nama">NAMA</label>
                <input 
                    type="text" 
                    id="nama"
                    name="nama" 
                    value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama'], ENT_QUOTES, 'UTF-8') : '' ?>"
                    placeholder="Nama mata kuliah (3-50 karakter)" >
                <?php if (isset($errors['nama'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['nama'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="sks">SKS</label>
                <input 
                    type="text" 
                    id="sks"
                    name="sks" 
                    value="<?= isset($_POST['sks']) ? htmlspecialchars($_POST['sks'], ENT_QUOTES, 'UTF-8') : '' ?>"
                    placeholder="Jumlah SKS (1-6)">
                <?php if (isset($errors['sks'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['sks'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <label for="semester">SEMESTER</label>
                <select id="semester" name="semester">
                    <option value="">-- Pilih Semester --</option>
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                        <option value="<?= $i ?>" <?= (isset($_POST['semester']) && $_POST['semester'] == $i) ? 'selected' : '' ?>>semester<?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <?php if (isset($errors['semester'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['semester'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-primary">Simpan Data</button>
        </form>
    </div>
</body>
</html> 
```

---
### **E. Buat Titik Masuk (`index.php`).**

```php
<?php

require __DIR__ . '/controllers/mk_controller.php';

    
```

----
### **F. Menjalankan Aplikasi.**

- Jalankan Apache (XAMPP).
- Akses di browser: `http://localhost/Pl/Prak PL/Week3/tugas_mvc/index.php`.

**Website MVC Daftar Mata Kuliah Sistem Informasi :**   
![Daftar Matkul SI](image-1.png)


---

### **1). Petunjuk Pengujian.**
    pengujian disini ditunjukan untuk melihat apakah function pada error sudah berjalan dengan fungsinya atau tidak, apakah fungsi tersebut sesuia dengan ketentuan yang berlaku dan dibuatkan dengan regex.           

- Uji submit kosong (harus muncul error). 

    ![sumbit kosong](image-2.png)


- Uji pola `kode` salah (mis. `if-101`, `IF10`) dan duplikat kode (harus ditolak).      

    Pola kode salah :   
    ![pola kode salah](image-3.png)


    Ketika kode sudah digunakan :      
    ![kode double](image-4.png)


- Uji `nama` terlalu pendek/panjang.

    Ketika input nama kurang dari 3-50 karakter dan ketika melebihi 50 karakter akan tetap sama seperti itu errornnya   
    ![terlalu pendek](image-5.png)



- Uji `sks` di luar rentang (0 atau 7) dan non-angka.

    Ketika rentang sks terlalu jauh :    
    ![rentang sks jauh](image-6.png)

---

### **2). Uji Kasus Valid: data baru muncul di tabel.**

1. Ketika semua form diisi dengan ketentuan yang berlaku
   ![Sesuai ketentuan form](image-7.png)

2. Data akan tertampil ditabel daftar matakuliah 
   ![daftar matkul yang ditambah](image-8.png)

3. Menjawab pada point tambahan (opsional tersebut)
   ketika search dan mencari matakuliah berdasarkan kode atau nama 

   Mencari dengan kode :         
   ![dengan kode](image-9.png)

    Mencari dengan nama :       
    ![dengan nama](image-10.png)

---

### **3). Tambahan Untuk Fitur Website.**
```
tambahan untuk fitur yang ada pada website ini seperti aksi hapus data dan mengembalikan data tersebut secara default kembali dengan `reset`
```

A.Ketika reset ke default data mata kuliah akan kembali seperti defaultnya: 
![reset ke default](image-11.png)
![setelah direset](image-12.png)


B.Fitur hapus data mata kuliah : 
![konfirm hapus](image-13.png)
![berhasil dihapus](image-14.png)
ketika semua dihapus akan diberikan function ini :
```php
 <?php else: ?>
    Tidak ada data mata kuliah.
    <div class="reset-info">
    </div>
<?php endif; ?>
```
dan seperti ini ketika data matakuliah dihapus semua : 
![dihapus semua](image-15.png)

----
## V. Checklist Keberhasilan

- [v] Struktur folder `controllers/`, `models/`, `views/` dan `index.php` dibuat di `Week2/`.
- [v] Kelas `Mahasiswa` terdefinisi di `models/Mahasiswa.php`.
- [v] Halaman menampilkan tabel data awal.
- [v] Form dapat mengirim data via POST dan menampilkan error jika input kosong.
- [v] Data valid akan tampil pada tabel setelah submit.
  
---

## VI. Troubleshooting Singkat

- Halaman putih/teks PHP mentah: pastikan mengakses via `http://localhost/...`, bukan buka file langsung.
- Include path error: gunakan `__DIR__` seperti pada contoh untuk path relatif yang aman.
- Perubahan tidak terlihat: simpan file, CTRL+F5 untuk hard refresh.
- Karakter spesial tampil aneh: gunakan `htmlspecialchars()` saat echo nilai dari input.
