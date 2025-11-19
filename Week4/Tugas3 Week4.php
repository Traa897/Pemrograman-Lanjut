<?php

class MataKuliah {
    private $kode;
    private $nama;
    private $sks;

    public function __construct($kode, $nama, $sks) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->sks = $sks;
    }

    public function getKode() {
        return $this->kode;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getSks() {
        return $this->sks;
    }

    public function ringkas() {
        return "{$this->kode} - {$this->nama} ({$this->sks})";
    }
}

class KRS {
    private $daftarMataKuliah = [];
    private $maxSks = 24;

    public function tambah(MataKuliah $mk) {
        if ($this->sudahAda($mk->getKode())) {
            return "DUPLICATE";
        }
        
        $totalSksSekarang = $this->totalSks();
        if (($totalSksSekarang + $mk->getSks()) > $this->maxSks) {
            return false; 
        }
        
        $this->daftarMataKuliah[] = $mk;
        return true;
    }

    public function sudahAda($kodeMk) {
        foreach ($this->daftarMataKuliah as $mk) {
            if ($mk->getKode() === $kodeMk) {
                return true;
            }
        }
        return false;
    }

    public function getDaftarKodeMk() {
        $daftarKode = [];
        foreach ($this->daftarMataKuliah as $mk) {
            $daftarKode[] = $mk->getKode();
        }
        return $daftarKode;
    }

    public function totalSks() {
        $total = 0;
        foreach ($this->daftarMataKuliah as $mk) {
            $total += $mk->getSks();
        }
        return $total;
    }

    public function daftar() {
        return $this->daftarMataKuliah;
    }

    public function sisaSks() {
        return $this->maxSks - $this->totalSks();
    }
}

$mataKuliahTersedia = [
    new MataKuliah('SI2514012', 'Pemrograman Lanjut	', 3),
    new MataKuliah('SI2514010', 'Basis Data', 3),
    new MataKuliah('SI2514015', 'Interaksi Manusia dan Komputer', 3),
    new MataKuliah('SI2514014', 'Desain Proses Bisnis', 4),
    new MataKuliah('SI2514011', 'Desain dan Manajemen Jaringan Komputer', 4),
    new MataKuliah('SI2514009', 'Matematika Diskrit 2', 2),
    new MataKuliah('SI2514013', 'Statistika Sistem Informasi', 3),
    new MataKuliah('SI2514024', 'Pemrograman Web	', 4),
    new MataKuliah('SI2514027', 'Cloud Computing', 2),
    new MataKuliah('SI2515046', 'IoT', 3),
];

session_start();

$krs = new KRS();
$pesan = '';

if (isset($_POST['reset'])) {
    unset($_SESSION['krs_data']);
    $pesan = "<div style='color: blue; margin: 10px 0;'>KRS telah direset!</div>";
}

if (isset($_SESSION['krs_data']) && !isset($_POST['reset'])) {
    foreach ($_SESSION['krs_data'] as $kodeMk) {
        foreach ($mataKuliahTersedia as $mk) {
            if ($mk->getKode() === $kodeMk) {
                $krs->tambah($mk);
                break;
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kode_mk']) && !empty($_POST['kode_mk']) && !isset($_POST['reset'])) {
    $kodeMk = $_POST['kode_mk'];
    
    $mkDipilih = null;
    foreach ($mataKuliahTersedia as $mk) {
        if ($mk->getKode() === $kodeMk) {
            $mkDipilih = $mk;
            break;
        }
    }
    
    if ($mkDipilih) {
        $totalSebelum = $krs->totalSks();
        $sksAkanDitambah = $mkDipilih->getSks();
        $totalSetelah = $totalSebelum + $sksAkanDitambah;
        
        $hasilTambah = $krs->tambah($mkDipilih);
        
        if ($hasilTambah === true) {
            if (!isset($_SESSION['krs_data'])) {
                $_SESSION['krs_data'] = [];
            }
            $_SESSION['krs_data'][] = $kodeMk;
            $pesan = "<div style='color: green; margin: 10px 0;'>✓ Mata kuliah {$mkDipilih->ringkas()} berhasil ditambahkan!</div>";
        } elseif ($hasilTambah === "DUPLICATE") {
            $pesan = "<div style='color: orange; margin: 10px 0;'>⚠️ Mata kuliah {$mkDipilih->getNama()} sudah ada dalam KRS Anda!</div>";
        } else {
            $sisaSks = $krs->sisaSks();
            $pesan = "<div style='color: red; margin: 10px 0;'>✗ ERROR: Tidak dapat menambahkan mata kuliah {$mkDipilih->getNama()}!<br>";
            $pesan .= "Total SKS saat ini: {$totalSebelum} | SKS mata kuliah ini: {$sksAkanDitambah} | Total akan jadi: {$totalSetelah}<br>";
            $pesan .= "Batas maksimal: 24 SKS | Sisa yang bisa diambil: {$sisaSks} SKS</div>";
        }
    }
}

$mataKuliahBelumDipilih = [];
$daftarKodeTerpilih = $krs->getDaftarKodeMk();

foreach ($mataKuliahTersedia as $mk) {
    if (!in_array($mk->getKode(), $daftarKodeTerpilih)) {
        $mataKuliahBelumDipilih[] = $mk;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem KRS - OOP Dasar</title>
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
            width: 120px;
            font-weight: bold;
        }
        
        .form-group select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 300px;
        }
        
        .btn {
            background-color: #007cba;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .btn:hover {
            background-color: #005a87;
        }
        
        .btn:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
        
        .btn-danger {
            background-color: #dc3545;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        .data-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        
        .mk-item {
            background-color: #e9ecef;
            padding: 8px 12px;
            margin: 5px 0;
            border-radius: 4px;
            border-left: 4px solid #007cba;
        }
        
        .mk-item.selected {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
            opacity: 0.7;
        }
        
        .mk-item.available {
            background-color: white;
            border-left: 4px solid #28a745;
        }
        
        .total-sks {
            font-size: 18px;
            font-weight: bold;
            color: #007cba;
            background-color: #e7f3ff;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
            margin: 15px 0;
        }
        
        .total-sks.full {
            color: #dc3545;
            background-color: #f8d7da;
            border: 2px solid #dc3545;
        }
        
        .available-mk {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 4px;
            background-color: #fafafa;
        }
        
        .info-box {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 4px;
            padding: 10px;
            margin: 10px 0;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <div class="main-title">Sistem KRS</div>
    
    <div class="container">
        <div class="section-title">Tambah Mata Kuliah</div>
        
        <?php if ($pesan): ?>
            <?= $pesan ?>
        <?php endif; ?>
        
        <?php if (empty($mataKuliahBelumDipilih)): ?>
            <div class="info-box">
                <strong> Semua mata kuliah sudah dipilih!</strong><br>
                Tidak ada mata kuliah yang tersisa untuk ditambahkan ke KRS.
            </div>
        <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label>Pilih Mata Kuliah:</label>
                    <select name="kode_mk">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach ($mataKuliahBelumDipilih as $mk): ?>
                            <option value="<?= $mk->getKode() ?>"><?= $mk->ringkas() ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn" <?= $krs->totalSks() >= 24 ? 'disabled' : '' ?>>
                    <?= $krs->totalSks() >= 24 ? 'SKS Penuh' : 'Tambah ke KRS' ?>
                </button>
            </form>
        <?php endif; ?>
        
        <form method="POST">
            <button type="submit" name="reset" class="btn btn-danger" onclick="return confirm('Yakin ingin mereset KRS?')">Reset KRS</button>
        </form>
        
        <div class="data-section">
            <strong>Status Mata Kuliah:</strong>
            <div class="available-mk">
                <?php foreach ($mataKuliahTersedia as $mk): ?>
                    <div class="mk-item <?= in_array($mk->getKode(), $daftarKodeTerpilih) ? 'selected' : 'available' ?>">
                        <?= $mk->ringkas() ?>
                        <?= in_array($mk->getKode(), $daftarKodeTerpilih) ? ' ✓ <em>(Sudah dipilih)</em>' : ' <em>(Tersedia)</em>' ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="section-title">Kartu Rencana Studi (KRS)</div>
        
        <div class="content">
            <?php if (empty($krs->daftar())): ?>
                <p><em>Belum ada mata kuliah yang dipilih.</em></p>
            <?php else: ?>
                <strong>Daftar Mata Kuliah:</strong>
                <?php foreach ($krs->daftar() as $mk): ?>
                    <div class="mk-item"><?= $mk->ringkas() ?> ✓</div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="total-sks <?= $krs->totalSks() >= 24 ? 'full' : '' ?>">
            Total SKS: <?= $krs->totalSks() ?> / 24
            <?php if ($krs->totalSks() >= 24): ?>
                <br><small> SKS sudah penuh!</small>
            <?php elseif ($krs->totalSks() > 0): ?>
                <br><small>Sisa SKS yang bisa diambil: <?= $krs->sisaSks() ?></small>
            <?php endif; ?>
        </div>
    </div>
    </div>
</body>
</html>