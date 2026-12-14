<?php
session_start();
<<<<<<< HEAD
require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/User.php';
=======
require_once '../../config/Database.php';
require_once '../../classes/User.php';
>>>>>>> fitur_admin_mata_pelajaran

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

<<<<<<< HEAD
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

=======
>>>>>>> fitur_admin_mata_pelajaran
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$userObj = new User();
$data = $userObj->getById($id);

if (!$data) {
    header("Location: index.php");
    exit;
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun - SchoolCare</title>
<<<<<<< HEAD
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css)" rel="stylesheet">
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css](https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css)" rel="stylesheet">
    <link href="[https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap)" rel="stylesheet">
=======
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
>>>>>>> fitur_admin_mata_pelajaran
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background-color: #EBF4F1; color: #1F3832; }
        .card { border: none; border-radius: 20px; background: #FFFFFF; box-shadow: 0 15px 35px rgba(15, 118, 110, 0.08); }
        .form-label { font-weight: 600; color: #0F766E; font-size: 14px; margin-bottom: 8px; }
        .form-control, .form-select { background-color: #F4FBF9; border: 2px solid #D1EBE5; border-radius: 12px; padding: 12px 16px; font-size: 15px; color: #145D55; }
        .form-control:focus, .form-select:focus { background-color: #FFFFFF; border-color: #0F766E; box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.15); color: #0F766E; }
        .btn-teal { background-color: #0F766E; color: #FFFFFF; border-radius: 12px; padding: 12px 24px; font-weight: 600; }
        .btn-teal:hover { background-color: #115E59; color: #FFFFFF; }
        .btn-outline-secondary { border-radius: 12px; padding: 12px 24px; font-weight: 600; border: 2px solid #CBD5E1; }
    </style>
</head>
<body>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 p-md-5">
                <div class="card-body p-0">
                    <h3 class="fw-bold mb-4 text-dark">Edit Akun Pengguna</h3>
<<<<<<< HEAD
                    <form action="update.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int) $data['id_user'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
=======

                    <form action="update.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int) $data['id_user'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= e($data['nama']) ?>" required>
                        </div>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= e($data['username']) ?>" required>
                        </div>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="mb-3">
                            <label class="form-label">Password Baru <span class="text-muted fw-normal small">(Kosongkan jika tidak ingin mengubah password)</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password baru jika ingin mengubah">
                        </div>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="mb-4">
                            <label class="form-label">Peran (Role)</label>
                            <select name="peran_aktif" class="form-select" required>
                                <?php $statusUser = $data['status'] ?? ''; ?>
                                <option value="admin" <?= $statusUser === 'admin' ? 'selected' : '' ?>>Administrator</option>
                                <option value="guru" <?= $statusUser === 'guru' ? 'selected' : '' ?>>Guru</option>
                                <option value="wali" <?= $statusUser === 'wali' ? 'selected' : '' ?>>Wali Murid</option>
                            </select>
                        </div>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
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
<<<<<<< HEAD
<script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js)"></script>
=======

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
>>>>>>> fitur_admin_mata_pelajaran
</body>
</html>