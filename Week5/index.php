<?php
if (file_exists('src/Core/Autoloader.php')) {
    require_once 'src/Core/Autoloader.php';
} else {
    die('<h1>Error: Autoloader not found!</h1><p>Please check if src/Core/Autoloader.php exists.</p>');
}

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\AsistenDosen;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo OOP Lanjutan - Week 4</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .highlight { background-color: #e8f4f8; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .summary { background-color: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .bonus { background-color: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0; border-left: 5px solid #28a745; }
        .person-detail { background-color: #f8f9fa; padding: 10px; margin: 5px 0; border-left: 4px solid #007bff; }
        .dosen-detail { border-left-color: #28a745; }
        .asisten-detail { border-left-color: #ffc107; }
        h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        h2 { color: #555; margin-top: 30px; }
        h3 { color: #666; }
        code { background-color: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>

<h1>Demo OOP Lanjutan - Week 4 Praktikum</h1>
<h5>Nama: Patra Ananda <br>
    NIM : 10241061
</h5>

<?php
echo "<h2>Membuat Instance Mahasiswa, Dosen & Asisten Dosen</h2>";

$mahasiswa1 = new Mahasiswa('M1', 'Patra Ananda', '10241061', 'Sistem Informasi');
$mahasiswa2 = new Mahasiswa('M2', 'Elsya Nur A.H', '10241026', 'Sistem Informasi');
$mahasiswa3 = new Mahasiswa('M3', 'Haikal', '10231080', 'Sistem Informasi');
$mahasiswa4 = new Mahasiswa('M4', 'Euraka', '10231071', 'Sistem Informasi');

$dosen1 = new Dosen('D1', 'Ir. I Putu Deny Arthawan Sugih Prabowo, M.Eng', 'Kurangg tau NIDNnya', 'DMJK');
$dosen2 = new Dosen('D2', 'Bu Rosa', 'Kurangg tau NIDNnya', 'Pemrograman Lanjut');

$asisten1 = new AsistenDosen('AS1', 'Euraka', '10231071', 'Sistem Informasi', 'DMJK');
$asisten2 = new AsistenDosen('AS2', 'Haikal', '10231080', 'Sistem Informasi', 'PL');

echo "<p>Berhasil membuat 4 Mahasiswa, 2 Dosen, dan 2 Asisten Dosen</p>";


$allPersons = [$mahasiswa1, $mahasiswa2, $mahasiswa3, $mahasiswa4, $dosen1, $dosen2, $asisten1, $asisten2];
$mahasiswaList = [$mahasiswa1, $mahasiswa2, $mahasiswa3, $mahasiswa4];
$dosenList = [$dosen1, $dosen2];
$asistenList = [$asisten1, $asisten2];
?>

<h2>1️. Daftar Semua Person (Mahasiswa, Dosen & Asisten) dengan Role & Email</h2>

<table>
<thead>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Role</th>
        <th>Email</th>
        <th>Deskripsi</th>
        <th>Perkenalan</th>
    </tr>
</thead>
<tbody>
<?php
foreach ($allPersons as $person) {
    $roleClass = strtolower(str_replace(' ', '-', $person->getRole()));
    $roleColor = match($person->getRole()) {
        'Dosen' => '#28a745',
        'Asisten Dosen' => '#ffc107',
        default => '#007bff'
    };
    
    echo "<tr class='{$roleClass}'>";
    echo "<td><strong>" . htmlspecialchars($person->getId()) . "</strong></td>";
    echo "<td>" . htmlspecialchars($person->getNama()) . "</td>";
    echo "<td><span style='color: {$roleColor}; font-weight: bold;'>" . htmlspecialchars($person->getRole()) . "</span></td>";
    echo "<td><code>" . htmlspecialchars($person->getEmail()) . "</code></td>";
    echo "<td>" . htmlspecialchars($person->deskripsi()) . "</td>";
    echo "<td><em>" . htmlspecialchars($person->introduce()) . "</em></td>";
    echo "</tr>";
}
?>
</tbody>
</table>

<h2>2️. Demonstrasi Method teach() untuk Dosen</h2>

<div class="highlight">
<?php
$mataKuliahPerDosen = [
    'D1' => [
        'Desain Managemen Jaringan Komputer'
    ],
    'D2' => [
        'Pemrograman Lanjut'
    ]
];

foreach ($dosenList as $dosen) {
    echo "<h3>" . htmlspecialchars($dosen->getNama()) . " (" . htmlspecialchars($dosen->getKeahlian()) . ")</h3>";
    
    $idDosen = $dosen->getId();
    $mataKuliahDosenIni = $mataKuliahPerDosen[$idDosen] ?? [];

    if (!empty($mataKuliahDosenIni)) {
        foreach ($mataKuliahDosenIni as $mk) {
            echo "<p>" . htmlspecialchars($dosen->teach($mk)) . "</p>";
        }
    } else {
        echo "<p>Belum ada mata kuliah yang diajarkan.</p>";
    }
    
    echo "<hr style='margin: 15px 0;'>";
}
?>
</div>

<h2>3️. Total Instance Person (Static Method)</h2>

<div class="summary">
    <?php
    $totalPerson = Mahasiswa::getJumlah();
    ?>
    <h3>Total Person yang telah dibuat: <strong style="color: #1c65d3ff; font-size: 1;"><?php echo $totalPerson; ?></strong></h3>
    <p><strong>Breakdown:</strong></p>
    <ul>
        <li>Mahasiswa: 4 orang</li>
        <li>Dosen: 2 orang</li>
        <li>Asisten Dosen: 2 orang</li>
        <li><strong>Total: <?php echo $totalPerson; ?> orang</strong></li>
    </ul>
</div>

<h2>4. Demonstrasi Method assist() untuk Asisten Dosen (BONUS)</h2>

<div class="bonus">
    <h3>Asisten Dosen Membantu Mengajar</h3>
    <?php
    $dosenPembimbing = [$dosen1, $dosen2];
    
    foreach ($asistenList as $index => $asisten) {
        echo "<div style='background: white; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
        echo "<h4>" . htmlspecialchars($asisten->getNama()) . " (NIM: " . htmlspecialchars($asisten->getNim()) . ")</h4>";
        echo "<p><strong>Mata Kuliah Diampu:</strong> " . htmlspecialchars($asisten->getMataKuliahDiampu()) . "</p>";
        if (isset($dosenPembimbing[$index])) {
             echo "<p style='color: #28a745; font-weight: bold;'>" . htmlspecialchars($asisten->assist($dosenPembimbing[$index]->getNama())) . "</p>";
        }
        echo "</div>";
    }
    ?>
   
</div>


<hr style="margin: 40px 0;">
</body>
</html>