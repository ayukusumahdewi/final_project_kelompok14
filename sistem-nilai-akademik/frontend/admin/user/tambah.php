<?php
session_start();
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
    <title>Tambah Akun - SchoolCare</title>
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
                    <div class="d-flex align-items-center mb-4">
                        <div class="p-3 rounded-4 me-3" style="background: #E6F4F1; color: #0F766E;">
                            <i class="bi bi-person-plus fs-3"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Tambah Akun Pengguna</h3>
                            <p class="text-muted mb-0 small">Buat akun baru untuk akses sistem.</p>
                        </div>
                    </div>

                    <form action="simpan.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required>
                        </div>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Contoh: budi_admin" required>
                        </div>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter" required>
                        </div>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="mb-4">
                            <label class="form-label">Peran (Role)</label>
                            <select name="peran_aktif" class="form-select" required>
                                <option value="">-- Pilih Peran --</option>
                                <option value="admin">Administrator</option>
                                <option value="guru">Guru</option>
                                <option value="wali">Wali Murid</option>
                            </select>
                        </div>
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-teal">Simpan Akun</button>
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