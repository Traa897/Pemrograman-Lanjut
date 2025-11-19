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