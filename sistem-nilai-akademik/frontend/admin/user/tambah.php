<?php
session_start();
require_once '../../../backend/config/Database.php';
require_once '../../../backend/classes/User.php';
require_once '../../../backend/classes/Guru.php';
require_once '../../../backend/classes/WaliMurid.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$userObj = new User();
$daftarRoles = $userObj->getRoles();

$guruObj = new Guru();
$daftarGuru = $guruObj->getAll();

$waliObj = new WaliMurid();
$daftarWali = $waliObj->getAll();

$roleDefault = $_GET['role'] ?? '';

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
    <title>Tambah Akun Pengguna - Akademika</title>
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
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-card-box me-3">
                            <i class="bi bi-person-plus-fill fs-3"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Buat Akun Pengguna Baru</h3>
                            <p class="text-muted mb-0 small">Tambahkan akun login untuk Guru, Orang Tua (Wali Murid), atau Admin.</p>
                        </div>
                    </div>

                    <form action="simpan.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                        <div class="mb-3">
                            <label class="form-label">Peran Akun (Role)</label>
                            <select name="kode_role" id="kode_role" class="form-select" onchange="aturPilihanReferensi()" required>
                                <option value="">-- Pilih Peran Pengguna --</option>
                                <?php foreach ($daftarRoles as $role): ?>
                                    <option value="<?= e($role['kode_role']) ?>" <?= $roleDefault === $role['kode_role'] ? 'selected' : '' ?>>
                                        <?= e($role['nama_role']) ?> (<?= e($role['kode_role']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="box_ref_guru">
                            <label class="form-label text-success">Pilih dari Data Guru (Opsional)</label>
                            <select class="form-select" onchange="isiNamaOtomatis(this.value)">
                                <option value="">-- Pilih Guru --</option>
                                <?php foreach ($daftarGuru as $g): ?>
                                    <option value="<?= e($g['nama_guru']) ?>"><?= e($g['nama_guru']) ?> (NIP: <?= e($g['nip']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="box_ref_wali">
                            <label class="form-label text-primary">Pilih dari Data Wali Murid / Orang Tua (Opsional)</label>
                            <select class="form-select" onchange="isiNamaOtomatis(this.value)">
                                <option value="">-- Pilih Orang Tua / Wali --</option>
                                <?php foreach ($daftarWali as $w): ?>
                                    <option value="<?= e($w['nama_wali']) ?>">
                                        <?= e($w['nama_wali']) ?> <?= !empty($w['daftar_anak']) ? '(Wali dari: ' . e($w['daftar_anak']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="input_nama" class="form-control" placeholder="Nama lengkap pengguna" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Username untuk login" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="index.php" class="btn btn-outline-secondary rounded-4 px-4 py-2 fw-semibold">Batal</a>
                            <button type="submit" class="btn btn-teal">
                                <i class="bi bi-check-lg me-1"></i> Simpan Akun
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function aturPilihanReferensi() {
    const role = document.getElementById('kode_role').value;
    document.getElementById('box_ref_guru').classList.add('d-none');
    document.getElementById('box_ref_wali').classList.add('d-none');

    if (role === 'guru_mapel' || role === 'wali_kelas' || role === 'kepala_sekolah') {
        document.getElementById('box_ref_guru').classList.remove('d-none');
    } else if (role === 'wali_murid') {
        document.getElementById('box_ref_wali').classList.remove('d-none');
    }
}

function isiNamaOtomatis(nama) {
    if (nama) {
        document.getElementById('input_nama').value = nama;
    }
}

document.addEventListener('DOMContentLoaded', aturPilihanReferensi);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>