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