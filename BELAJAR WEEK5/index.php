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