<?php
session_start();
require_once '../../../backend/config/Database.php';
require_once '../../../backend/classes/User.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$userObj = new User();
$data = $userObj->getById($id);
$daftarRoles = $userObj->getRoles();

if (!$data) {
    header("Location: index.php");
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun Pengguna - Akademika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 animate-fade-up">
            <div class="card p-4 p-md-5">
                <div class="card-body p-0">
                    <h3 class="fw-bold mb-4 text-dark">Edit Akun Pengguna</h3>
                    <form action="update.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int) $data['id_user'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= e($data['nama']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= e($data['username']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru <span class="text-muted fw-normal small">(Kosongkan jika tidak diubah)</span></label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Peran Akses (Role)</label>
                            <select name="kode_role" class="form-select" required>
                                <?php foreach ($daftarRoles as $role): ?>
                                    <option value="<?= e($role['kode_role']) ?>" <?= ($data['kode_role'] ?? '') === $role['kode_role'] ? 'selected' : '' ?>>
                                        <?= e($role['nama_role']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="index.php" class="btn btn-outline-secondary rounded-4 px-4 py-2 fw-semibold">Batal</a>
                            <button type="submit" class="btn btn-teal">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>