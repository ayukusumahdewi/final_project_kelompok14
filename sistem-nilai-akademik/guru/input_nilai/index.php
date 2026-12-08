<?php
session_start();
require_once '../../config/Database.php';

// Pastikan yang login adalah guru mapel
if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'guru_mapel') {
    header("Location: ../../login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$idGuruLogin = $_SESSION['id_user'];

$nama = $_SESSION['nama'] ?? 'Guru';
$namaPeran = 'Guru Mata Pelajaran';

$menuAktif = [
    ['Dashboard', 'bi-speedometer2', '../../dashboard.php'],
    ['Mata Pelajaran Saya', 'bi-book', '../mata_pelajaran/index.php'],
    ['Kelas yang Diajar', 'bi-building', '../kelas_ajar/index.php'],
    ['Data Siswa', 'bi-people', '../siswa/index.php'],
    ['Input Nilai', 'bi-pencil-square', 'index.php'],
    ['Rekap Nilai', 'bi-file-earmark-bar-graph', '../rekap_nilai/index.php']
];

// Ambil data nilai siswa khusus untuk mata pelajaran yang diajar oleh guru yang login
$dataNilai = [];
try {
    $sql = "SELECT n.*, s.nama_lengkap, s.nis, m.nama_mapel 
            FROM nilai n 
            JOIN siswa s ON n.id_siswa = s.id_siswa
            JOIN mata_pelajaran m ON n.id_mapel = m.id_mapel
            WHERE m.id_guru = :id_guru
            ORDER BY n.id_nilai DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute([':id_guru' => $idGuruLogin]);
    $dataNilai = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $dataNilai = [];
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai Siswa - SchoolCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background-color: #EBF4F1; color: #1F3832; }
        .sidebar-container { background: linear-gradient(180deg, #0F766E 0%, #115E59 100%); min-height: 100vh; box-shadow: 4px 0 20px rgba(15, 118, 110, 0.08); }
        .brand-icon-box { width: 50px; height: 50px; background: rgba(255, 255, 255, 0.15); color: #FFFFFF; border-radius: 14px; display: flex; justify-content: center; align-items: center; font-size: 24px; }
        .nav-pills .nav-link:hover { background-color: rgba(255, 255, 255, 0.1); color: #FFFFFF !important; }
        .active-menu { background-color: #14B8A6 !important; box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3); }
        .navbar-custom { background: rgba(255, 255, 255, 0.85) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(15, 118, 110, 0.1); }
        .card { border: none; border-radius: 16px; background: #FFFFFF; box-shadow: 0 10px 30px rgba(15, 118, 110, 0.05); }
        .btn-teal { background-color: #0F766E; color: #FFFFFF; }
        .btn-teal:hover { background-color: #115E59; color: #FFFFFF; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand navbar-custom sticky-top px-3 py-2">
    <div class="container-fluid">
        <button class="btn btn-outline-teal d-lg-none me-2 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
            <i class="bi bi-list fs-4" style="color: #0F766E;"></i>
        </button>
        <span class="navbar-brand fw-bold" style="color: #0F766E;">Input & Kelola Nilai Siswa</span>
        <div class="ms-auto dropdown">
            <button class="btn btn-light rounded-pill px-3 py-1.5 border d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5" style="color: #0F766E;"></i>
                <span class="d-none d-sm-inline fw-semibold text-secondary"><?= htmlspecialchars($nama) ?></span>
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
                    <h5 class="fw-bold text-white mb-0">SchoolCare</h5>
                    <small class="text-white-50">Academic System</small>
                </div>
                <hr class="border-secondary opacity-50">
                <small class="text-white-50 fw-semibold px-2" style="font-size: 11px; letter-spacing: 1px;">MENU UTAMA</small>
                <ul class="nav nav-pills flex-column gap-1 mt-2">
                    <?php foreach ($menuAktif as $item): ?>
                        <?php $aktif = ($item[0] === 'Input Nilai'); ?>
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
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </div>
            </div>
        </aside>

        <main class="col-12 col-lg-10 p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h3 class="fw-bold mb-1 text-dark">Data Input Nilai Siswa</h3>
                    <p class="text-muted mb-0">Kelola nilai siswa untuk mata pelajaran yang Anda ampu.</p>
                </div>
                <div>
                    <a href="tambah.php" class="btn btn-teal rounded-3 px-3">
                        <i class="bi bi-plus-circle me-1"></i> Input Nilai Baru
                    </a>
                </div>
            </div>

            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="bi bi-check-circle me-2"></i> <?= e($_GET['pesan']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card p-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light text-uppercase fs-7 text-secondary">
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Nilai Akhir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($dataNilai)): ?>
                                    <?php foreach ($dataNilai as $no => $row): ?>
                                        <tr>
                                            <td><?= $no + 1 ?></td>
                                            <td><?= e($row['nis'] ?? '-') ?></td>
                                            <td class="fw-semibold"><?= e($row['nama_lengkap']) ?></td>
                                            <td><?= e($row['nama_mapel']) ?></td>
                                            <td><span class="badge bg-teal bg-opacity-15 text-dark fw-bold px-3 py-2"><?= e($row['nilai_akhir']) ?></span></td>
                                            <td>
                                                <a href="edit.php?id=<?= (int) $row['id_nilai'] ?>" class="btn btn-warning btn-sm rounded-2 text-white px-2">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="hapus.php?id=<?= (int) $row['id_nilai'] ?>" class="btn btn-danger btn-sm rounded-2 px-2" onclick="return confirm('Yakin ingin menghapus data nilai ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada data nilai yang diinput untuk mata pelajaran Anda.</td>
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