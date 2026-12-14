<?php
session_start();
 fitur_admin
require_once '../../config/Database.php';
require_once '../../classes/Siswa.php';

require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/Siswa.php';
 main

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

 fitur_admin

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

 main
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$siswa = new Siswa();
$data = $siswa->getById($id);
$dataKelas = $siswa->getKelas();
 fitur_admin

$dataWali = $siswa->getWaliMurid();
 main

if (!$data) {
    header("Location: index.php");
    exit;
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
 fitur_admin


 main
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa SD - SchoolCare</title>
 fitur_admin
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css)" rel="stylesheet">
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css](https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css)" rel="stylesheet">
    <link href="[https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap)" rel="stylesheet">
 main
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background-color: #EBF4F1; color: #1F3832; }
        .card { border: none; border-radius: 20px; background: #FFFFFF; box-shadow: 0 15px 35px rgba(15, 118, 110, 0.08); }
        .form-label { font-weight: 600; color: #0F766E; font-size: 14px; margin-bottom: 8px; }
        .form-control, .form-select { background-color: #F4FBF9; border: 2px solid #D1EBE5; border-radius: 12px; padding: 12px 16px; font-size: 15px; color: #145D55; transition: all 0.3s ease; }
        .form-control:focus, .form-select:focus { background-color: #FFFFFF; border-color: #0F766E; box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.15); color: #0F766E; }
 fitur_admin
        .form-select { cursor: pointer; background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230F766E' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 1rem center; background-size: 16px 12px; }

        .form-select { cursor: pointer; background-image: url("data:image/svg+xml,%3csvg xmlns='[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230F766E' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 1rem center; background-size: 16px 12px; }
 main
        .btn-teal { background-color: #0F766E; color: #FFFFFF; border-radius: 12px; padding: 12px 24px; font-weight: 600; }
        .btn-teal:hover { background-color: #115E59; color: #FFFFFF; }
        .btn-outline-secondary { border-radius: 12px; padding: 12px 24px; font-weight: 600; border: 2px solid #CBD5E1; }
    </style>
</head>
<body>
 fitur_admin


 main
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 p-md-5">
                <div class="card-body p-0">
                    <h3 class="fw-bold mb-4 text-dark">Edit Data Siswa SD</h3>
 fitur_admin

                    <form action="update.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int) $data['id_siswa'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">


                    <form action="update.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int) $data['id_siswa'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
 main
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" name="nis" class="form-control" value="<?= e($data['nis']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NISN</label>
                                <input type="text" name="nisn" class="form-control" value="<?= e($data['nisn']) ?>">
                            </div>
                        </div>
 fitur_admin


 main
                        <div class="mb-3">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text" name="nama_siswa" class="form-control" value="<?= e($data['nama_siswa']) ?>" required>
                        </div>
 fitur_admin


 main
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="L" <?= $data['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= $data['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelas SD</label>
                                <select name="id_kelas" class="form-select" required>
                                    <?php foreach ($dataKelas as $kelas): ?>
                                        <option value="<?= (int) $kelas['id_kelas'] ?>" <?= $data['id_kelas'] == $kelas['id_kelas'] ? 'selected' : '' ?>>
                                            <?= e($kelas['nama_kelas']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
 fitur_admin


 main
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?= e($data['tempat_lahir']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= e($data['tanggal_lahir']) ?>">
                            </div>
                        </div>
 fitur_admin


 main
                        <div class="mb-3">
                            <label class="form-label">Orang Tua / Wali Murid</label>
                            <select name="id_wali" class="form-select">
                                <option value="">-- Pilih Wali Murid (Opsional) --</option>
 fitur_admin
                                <?php 
                                $dataWali = $siswa->getWaliMurid();
                                foreach ($dataWali as $wali): 
                                    // Cek apakah wali ini adalah wali si siswa yang sedang diedit
                                    $selected = ($data['id_wali'] == $wali['id_wali']) ? 'selected' : '';
                                ?>
                                    <option value="<?= (int) $wali['id_wali'] ?>" <?= $selected ?>>
                                        <?= htmlspecialchars($wali['nama_wali']) ?>

                                <?php foreach ($dataWali as $wali): ?>
                                    <?php $selected = ($data['id_wali'] == $wali['id_wali']) ? 'selected' : ''; ?>
                                    <option value="<?= (int) $wali['id_wali'] ?>" <?= $selected ?>>
                                        <?= e($wali['nama_wali']) ?>
 main
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
 fitur_admin


 main
                        <div class="mb-4">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= e($data['alamat']) ?></textarea>
                        </div>
 fitur_admin


 main
                        <div class="d-flex justify-content-end gap-2">
                            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-teal">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
 fitur_admin

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js)"></script>
 main
</body>
</html>