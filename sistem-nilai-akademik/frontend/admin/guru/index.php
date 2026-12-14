<?php
session_start();
 fitur_admin
 HEAD

fitur_admin_guru
 main

require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/Guru.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../../login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$guru = new Guru();
$daftarGuru = $guru->getAll();

$nama = $_SESSION['nama'] ?? 'Administrator';
$pesan = $_GET['pesan'] ?? '';

require_once '../../config/Database.php';
require_once '../../classes/Guru.php';

// Pastikan hanya admin yang dapat mengakses
if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$guru = new Guru();
$dataGuru = $guru->getAll();

$nama = $_SESSION['nama'] ?? 'Admin';
$namaPeran = 'Administrator';

// Menu sidebar khusus admin
$menuAktif = [
    ['Dashboard', 'bi-speedometer2', '../../dashboard.php'],
    ['Data Siswa', 'bi-people', '../siswa/index.php'],
    ['Data Guru', 'bi-person-workspace', 'index.php'],
    ['Data Wali Murid', 'bi-person-hearts', '../wali_murid/index.php'],
    ['Data Kelas', 'bi-building', '../kelas/index.php'],
    ['Mata Pelajaran', 'bi-book', '../mata_pelajaran/index.php'],
    ['Akun Pengguna', 'bi-person-lock', '../user/index.php'],
    ['Pengaturan Nilai', 'bi-gear', '../pengaturan_nilai/index.php'],
    ['Laporan', 'bi-file-earmark-text', '../laporan/index.php']
];
 fitur_admin_mata_pelajaran

require_once '../../config/Database.php';
require_once '../../classes/Guru.php';

// Pastikan hanya admin yang dapat mengakses
if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$guru = new Guru();
$dataGuru = $guru->getAll();

$nama = $_SESSION['nama'] ?? 'Admin';
$namaPeran = 'Administrator';

// Menu sidebar khusus admin
$menuAktif = [
    ['Dashboard', 'bi-speedometer2', '../../dashboard.php'],
    ['Data Siswa', 'bi-people', '../siswa/index.php'],
    ['Data Guru', 'bi-person-workspace', 'index.php'],
    ['Data Wali Murid', 'bi-person-hearts', '../wali_murid/index.php'],
    ['Data Kelas', 'bi-building', '../kelas/index.php'],
    ['Mata Pelajaran', 'bi-book', '../mata_pelajaran/index.php'],
    ['Akun Pengguna', 'bi-person-lock', '../user/index.php'],
    ['Pengaturan Nilai', 'bi-gear', '../pengaturan_nilai/index.php'],
    ['Laporan', 'bi-file-earmark-text', '../laporan/index.php']
];
main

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
    <title>Data Guru - SchoolCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background-color: #EBF4F1; color: #1F3832; }

        .sidebar-container {
            background: linear-gradient(180deg, #0F766E 0%, #115E59 100%);
            min-height: 100vh;
            box-shadow: 4px 0 20px rgba(15, 118, 110, 0.08);
        }

        .brand-icon-box {
            width: 50px; height: 50px;
            background: rgba(255, 255, 255, 0.15);
            color: #FFFFFF; border-radius: 14px;
            display: flex; justify-content: center; align-items: center;
            font-size: 24px;
        }

        .nav-pills .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #FFFFFF !important;
        }

        .active-menu {
            background-color: #14B8A6 !important;
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3);
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(15, 118, 110, 0.1);
        }

        .card {
 fitur_admin
 HEAD
            border: none; border-radius: 18px;

            border: none; border-radius: 16px;
 fitur_admin_mata_pelajaran

fitur_admin_guru
            border: none; border-radius: 18px;

            border: none; border-radius: 16px;
main
 main
            background: #FFFFFF;
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.05);
        }

 fitur_admin
 HEAD

fitur_admin_guru
 main
        .btn-teal {
            background-color: #0F766E;
            color: #FFFFFF;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
        }

        .btn-teal:hover {
            background-color: #115E59;
            color: #FFFFFF;
        }

        .table thead th {
            background-color: #F4FBF9;
            color: #0F766E;
            font-weight: 600;
            border-bottom: 2px solid #D1EBE5;
            white-space: nowrap;
        }
 fitur_admin

        .btn-teal { background-color: #0F766E; color: #FFFFFF; }
        .btn-teal:hover { background-color: #115E59; color: #FFFFFF; }
 fitur_admin_mata_pelajaran


        .btn-teal { background-color: #0F766E; color: #FFFFFF; }
        .btn-teal:hover { background-color: #115E59; color: #FFFFFF; }
 main
 main
    </style>
</head>
<body>

 fitur_admin
 HEAD

fitur_admin_guru
 main
<!-- NAVBAR -->
<nav class="navbar navbar-expand navbar-custom sticky-top px-3 py-2">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold" style="color: #0F766E;">Manajemen Data Guru</span>

        <div class="ms-auto dropdown">
            <button class="btn btn-light rounded-pill px-3 py-1.5 border d-flex align-items:center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5" style="color: #0F766E;"></i>
                <span class="d-none d-sm-inline fw-semibold text-secondary"><?= e($nama) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-2">
                <li><span class="dropdown-item-text small text-muted">Peran: <strong>Administrator</strong></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger rounded-3 py-2" href="../../../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
 fitur_admin


 main
<!-- NAVBAR ATAS -->
<nav class="navbar navbar-expand navbar-custom sticky-top px-3 py-2">
    <div class="container-fluid">
        <button class="btn btn-outline-teal d-lg-none me-2 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
            <i class="bi bi-list fs-4" style="color: #0F766E;"></i>
        </button>

        <span class="navbar-brand fw-bold" style="color: #0F766E;">Manajemen Data Guru</span>

        <div class="ms-auto dropdown">
            <button class="btn btn-light rounded-pill px-3 py-1.5 border d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5" style="color: #0F766E;"></i>
                <span class="d-none d-sm-inline fw-semibold text-secondary"><?= htmlspecialchars($nama) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-2">
                <li><span class="dropdown-item-text small text-muted">Peran: <strong><?= $namaPeran ?></strong></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger rounded-3 py-2" href="../../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
 fitur_admin
 fitur_admin_mata_pelajaran

main
 main
            </ul>
        </div>
    </div>
</nav>

 fitur_admin
 HEAD

fitur_admin_guru
 main
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-lg-2 sidebar-container p-0 d-none d-lg-block sticky-top" style="height: 100vh; overflow-y: auto;">
            <div class="p-3 text-white">
                <div class="text-center mb-4 pt-3">
                    <div class="brand-icon-box mx-auto mb-2">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-0">SchoolCare</h5>
                    <small class="text-white-50">Academic System</small>
                </div>

                <hr class="border-secondary opacity-50">

                <small class="text-white-50 fw-semibold px-2" style="font-size: 11px; letter-spacing: 1px;">
                    MENU UTAMA
                </small>

                <ul class="nav nav-pills flex-column gap-1 mt-2">
                    <li class="nav-item">
                        <a href="../../../dashboard.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center text-white-50">
                            <i class="bi bi-speedometer2 me-3 fs-5"></i>
                            <span class="fw-medium">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../siswa/index.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center text-white-50">
                            <i class="bi bi-people me-3 fs-5"></i>
                            <span class="fw-medium">Data Siswa</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center active-menu text-white">
                            <i class="bi bi-person-workspace me-3 fs-5"></i>
                            <span class="fw-medium">Data Guru</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../wali_murid/index.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center text-white-50">
                            <i class="bi bi-person-hearts me-3 fs-5"></i>
                            <span class="fw-medium">Data Wali Murid</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../kelas/index.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center text-white-50">
                            <i class="bi bi-building me-3 fs-5"></i>
                            <span class="fw-medium">Data Kelas</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../mata_pelajaran/index.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center text-white-50">
                            <i class="bi bi-book me-3 fs-5"></i>
                            <span class="fw-medium">Mata Pelajaran</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../user/index.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center text-white-50">
                            <i class="bi bi-person-lock me-3 fs-5"></i>
                            <span class="fw-medium">Akun Pengguna</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../pengaturan_nilai/index.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center text-white-50">
                            <i class="bi bi-gear me-3 fs-5"></i>
                            <span class="fw-medium">Pengaturan Nilai</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../laporan/index.php" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center text-white-50">
                            <i class="bi bi-file-earmark-text me-3 fs-5"></i>
                            <span class="fw-medium">Laporan</span>
                        </a>
                    </li>
                </ul>

                <div class="mt-5 pt-4">
                    <a href="../../../logout.php" class="btn btn-outline-light w-100 rounded-3 py-2 d-flex align-items-center justify-content-center border-opacity-50">
 fitur_admin


 main
<!-- SIDEBAR MOBILE -->
<div class="offcanvas offcanvas-start sidebar-container d-lg-none border-0" tabindex="-1" id="sidebarMobile">
    <div class="offcanvas-header border-bottom border-secondary opacity-50">
        <h5 class="offcanvas-title fw-bold text-white">Navigasi Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="p-3 text-white">
            <div class="text-center mb-4 pt-3">
                <div class="brand-icon-box mx-auto mb-2"><i class="bi bi-mortarboard-fill"></i></div>
                <h5 class="fw-bold text-white mb-0">SchoolCare</h5>
                <small class="text-white-50">Academic System</small>
            </div>
            <hr class="border-secondary opacity-50">
            <ul class="nav nav-pills flex-column gap-1 mt-2">
                <?php foreach ($menuAktif as $item): ?>
                    <?php $aktif = ($item[0] === 'Data Guru'); ?>
                    <li class="nav-item">
                        <a href="<?= $item[2] ?>" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu text-white' : 'text-white-50' ?>">
                            <i class="bi <?= $item[1] ?> me-3 fs-5"></i>
                            <span class="fw-medium"><?= $item[0] ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<!-- LAYOUT UTAMA -->
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR DESKTOP -->
        <aside class="col-lg-2 sidebar-container p-0 d-none d-lg-block sticky-top" style="height: 100vh; overflow-y: auto;">
            <div class="p-3 text-white">
                <div class="text-center mb-4 pt-3">
                    <div class="brand-icon-box mx-auto mb-2"><i class="bi bi-mortarboard-fill"></i></div>
                    <h5 class="fw-bold text-white mb-0">SchoolCare</h5>
                    <small class="text-white-50">Academic System</small>
                </div>
                <hr class="border-secondary opacity-50">
                <small class="text-white-50 fw-semibold px-2" style="font-size: 11px; letter-spacing: 1px;">MENU UTAMA</small>
                
                <ul class="nav nav-pills flex-column gap-1 mt-2">
                    <?php foreach ($menuAktif as $item): ?>
                        <?php $aktif = ($item[0] === 'Data Guru'); ?>
                        <li class="nav-item">
                            <a href="<?= $item[2] ?>" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu text-white' : 'text-white-50' ?>">
                                <i class="bi <?= $item[1] ?> me-3 fs-5"></i>
                                <span class="fw-medium"><?= $item[0] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="mt-5 pt-4">
                    <a href="../../logout.php" class="btn btn-outline-light w-100 rounded-3 py-2 d-flex align-items-center justify-content-center border-opacity-50">
 fitur_admin
 fitur_admin_mata_pelajaran

 main
 main
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </div>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="col-12 col-lg-10 p-4 p-md-5">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
 fitur_admin
 HEAD

 fitur_admin_guru
 main
                    <h3 class="fw-bold text-dark mb-1">Data Guru</h3>
                    <p class="text-muted mb-0">Kelola daftar guru dan wali kelas di sistem SchoolCare.</p>
                </div>
                <a href="create.php" class="btn btn-teal">
                    <i class="bi bi-plus-lg me-2"></i> Tambah Guru
                </a>
            </div>

            <?php if ($pesan): ?>
                <?php $isError = stripos($pesan, 'gagal') !== false; ?>
                <div class="alert <?= $isError ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                    <i class="bi <?= $isError ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill' ?> me-2"></i>
                    <?= e($pesan) ?>
 fitur_admin



 main
                    <h3 class="fw-bold mb-1 text-dark">Data Guru</h3>
                    <p class="text-muted mb-0">Kelola informasi tenaga pendidik dan guru di sekolah.</p>
                </div>
                <div>
                    <a href="tambah.php" class="btn btn-teal rounded-3 px-3">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Guru
                    </a>
                </div>
            </div>

            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="bi bi-check-circle me-2"></i> <?= e($_GET['pesan']) ?>
 fitur_admin
 fitur_admin_mata_pelajaran

 main
 main
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

 fitur_admin
 HEAD

 fitur_admin_guru
 main
            <div class="card p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="py-3 px-3">No</th>
                                <th class="py-3">NIP</th>
                                <th class="py-3">Nama Guru</th>
                                <th class="py-3">Jenis Kelamin</th>
                                <th class="py-3">No. Telepon</th>
                                <th class="py-3">Alamat</th>
                                <th class="py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftarGuru)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada data guru yang tersimpan.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftarGuru as $i => $row): ?>
                                    <tr>
                                        <td class="px-3 fw-semibold"><?= $i + 1 ?></td>
                                        <td><?= e($row['nip']) ?></td>
                                        <td class="fw-semibold text-dark"><?= e($row['nama_guru']) ?></td>
                                        <td>
                                            <?= $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : ($row['jenis_kelamin'] === 'P' ? 'Perempuan' : '-') ?>
                                        </td>
                                        <td><?= e($row['no_telepon'] ?: '-') ?></td>
                                        <td><?= e($row['alamat'] ?: '-') ?></td>
                                        <td class="text-center text-nowrap">
                                            <a href="edit.php?id=<?= (int) $row['id_guru'] ?>" class="btn btn-sm btn-warning text-white rounded-3 me-1" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="hapus.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data guru <?= e($row['nama_guru']) ?>?');">
                                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                                <input type="hidden" name="id" value="<?= (int) $row['id_guru'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger rounded-3" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
 fitur_admin


 main
            <div class="card p-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light text-uppercase fs-7 text-secondary">
                                <tr>
                                    <th>No</th>
                                    <th>NIP</th>
                                    <th>Nama Guru</th>
                                    <th>Kelamin</th>
                                    <th>No. Telepon</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($dataGuru) > 0): ?>
                                    <?php foreach ($dataGuru as $no => $row): ?>
                                        <tr>
                                            <td><?= $no + 1 ?></td>
                                            <td class="fw-semibold"><?= e($row['nip']) ?></td>
                                            <td><?= e($row['nama_guru']) ?></td>
                                            <td><?= $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                            <td><?= e($row['no_telepon'] ?: '-') ?></td>
                                            <td><?= e($row['alamat'] ?: '-') ?></td>
                                            <td>
                                                <a href="edit.php?id=<?= (int) $row['id_guru'] ?>" class="btn btn-warning btn-sm rounded-2 text-white px-2">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="hapus.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                                    <input type="hidden" name="id" value="<?= (int) $row['id_guru'] ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm rounded-2 px-2">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada data guru yang tersimpan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
 fitur_admin
 fitur_admin_mata_pelajaran

 main
 main
                </div>
            </div>

        </main>
 fitur_admin
 HEAD


 fitur_admin_mata_pelajaran

 fitur_admin_guru


 main
 main
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>