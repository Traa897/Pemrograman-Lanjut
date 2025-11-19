<?php

use App\Models\Mahasiswa;
use App\Models\Person;

// Memuat autoloader untuk menangani semua class secara otomatis
require_once __DIR__ . '/src/Core/Autoloader.php';

// Menyiapkan data mahasiswa dalam bentuk array
$data_mahasiswa = [
    [
        'id' => '1',
        'nama' => 'haikal',
        'nim' => '10231080',
        'jurusan' => 'Informatika'
    ],
    [
        'id' => '2',
        'nama' => 'aril',
        'nim' => '10231081',
        'jurusan' => 'Sistem Informasi'
    ],
    [
        'id' => '3',
        'nama' => 'irpan',
        'nim' => '10231082',
        'jurusan' => 'teknik lantai'
    ],
];

// Membuat array untuk menampung objek-objek Mahasiswa
$mahasiswas = [];

// Melakukan iterasi pada data untuk membuat instance/objek dari class Mahasiswa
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
            // Menampilkan data setiap mahasiswa dalam baris tabel
            // Kita menggunakan $key untuk mengambil data NIM dari array $data_mahasiswa
            // karena properti nim di class Mahasiswa bersifat private
            foreach ($mahasiswas as $key => $mahasiswa) :
            ?>
                <tr>
                    <td><?php echo $mahasiswa->getId(); ?></td>
                    <td><?php echo $data_mahasiswa[$key]['nim']; ?></td>
                    <td><?php echo $mahasiswa->getNama(); ?></td>
                    <td><?php echo $mahasiswa->getRole(); ?></td>
                    <td><?php echo $mahasiswa->introduce(); ?></td>
                    <td><?php echo $mahasiswa->deskripsi(); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Static Counter (Person::getJumlah()): <?php echo Person::getJumlah(); ?></p>

</body>
</html>