<?php
session_start();
require_once '../../../backend/config/Database.php';
require_once '../../../backend/classes/User.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$userObj = new User();
$dataUsers = $userObj->getAll();

$nama = $_SESSION['nama'] ?? 'Admin';
$namaPeran = 'Administrator';

$menuAktif = [
    ['Dashboard', 'bi-speedometer2', '../../dashboard.php'],
    ['Data Siswa', 'bi-people', '../siswa/index.php'],
    ['Data Guru', 'bi-person-workspace', '../guru/index.php'],
    ['Data Wali Murid', 'bi-person-hearts', '../wali_murid/index.php'],
    ['Data Kelas', 'bi-building', '../kelas/index.php'],
    ['Mata Pelajaran', 'bi-book', '../mata_pelajaran/index.php'],
    ['Akun Pengguna', 'bi-person-lock', 'index.php'],
    ['Pengaturan Nilai', 'bi-gear', '../pengaturan_nilai/index.php'],
    ['Laporan', 'bi-file-earmark-text', '../laporan/index.php']
];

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
    <title>Akun Pengguna - Akademika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand navbar-custom sticky-top px-3 py-2">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold" style="color: #064E3B;">Manajemen Akun Pengguna</span>
        <div class="ms-auto dropdown">
            <button class="btn btn-light rounded-pill px-3 py-1.5 border d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5" style="color: #064E3B;"></i>
                <span class="fw-semibold text-secondary"><?= e($nama) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-2">
                <li><span class="dropdown-item-text small text-muted">Peran: <strong><?= $namaPeran ?></strong></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger rounded-3 py-2" href="../../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 sidebar-container p-0 d-none d-lg-block sticky-top" style="height: 100vh; overflow-y: auto;">
            <div class="p-3 text-white">
                <div class="text-center mb-4 pt-3">
                    <div class="brand-icon-box mx-auto mb-2"><i class="bi bi-mortarboard-fill"></i></div>
                    <h5 class="fw-bold brand-title mb-0">Akademika</h5>
                    <small class="text-white-50">Academic System</small>
                </div>
                <hr class="border-light opacity-25">
                <ul class="nav nav-pills flex-column gap-1 mt-2">
                    <?php foreach ($menuAktif as $item): ?>
                        <?php $aktif = ($item[0] === 'Akun Pengguna'); ?>
                        <li class="nav-item">
                            <a href="<?= $item[2] ?>" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu' : 'text-white-50' ?>">
                                <i class="bi <?= $item[1] ?> me-3 fs-5"></i>
                                <span class="fw-medium"><?= $item[0] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-5 pt-4">
                    <a href="../../logout.php" class="btn btn-outline-light w-100 rounded-3 py-2">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </div>
            </div>
        </aside>

        <main class="col-12 col-lg-10 p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 animate-fade-up">
                <div>
                    <h3 class="fw-bold mb-1 text-dark">Akun Login Pengguna</h3>
                    <p class="text-muted mb-0">Kelola akun login untuk Administrator, Guru, dan Orang Tua (Wali Murid).</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="tambah.php?role=guru_mapel" class="btn btn-outline-success rounded-4 px-3 fw-semibold">
                        <i class="bi bi-person-workspace me-1"></i> + Akun Guru
                    </a>
                    <a href="tambah.php?role=wali_murid" class="btn btn-outline-primary rounded-4 px-3 fw-semibold">
                        <i class="bi bi-person-hearts me-1"></i> + Akun Orang Tua
                    </a>
                    <a href="tambah.php" class="btn btn-teal px-3">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Akun
                    </a>
                </div>
            </div>

            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm animate-fade-up" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= e($_GET['pesan']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card p-3 animate-fade-up delay-1">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Peran Akses (Role)</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($dataUsers)): ?>
                                    <?php foreach ($dataUsers as $no => $row): ?>
                                        <tr>
                                            <td><?= $no + 1 ?></td>
                                            <td class="fw-bold text-dark"><?= e($row['nama']) ?></td>
                                            <td><code><?= e($row['username']) ?></code></td>
                                            <td>
                                                <span class="badge-role"><?= e($row['nama_roles'] ?: 'Belum Ada Role') ?></span>
                                            </td>
                                            <td><span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill"><?= e(ucfirst($row['status'])) ?></span></td>
                                            <td>
                                                <a href="edit.php?id=<?= (int) $row['id_user'] ?>" class="btn btn-warning btn-sm rounded-3 text-white px-2.5">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ($row['id_user'] != $_SESSION['id_user']): ?>
                                                    <form action="hapus.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                                        <input type="hidden" name="id" value="<?= (int) $row['id_user'] ?>">
                                                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                                        <button type="submit" class="btn btn-danger btn-sm rounded-3 px-2.5">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada data akun pengguna.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>