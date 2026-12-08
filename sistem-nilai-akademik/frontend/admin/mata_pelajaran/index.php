<?php
session_start();
if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$nama = $_SESSION['nama'] ?? 'Admin';
$namaPeran = 'Administrator';

$menuAktif = [
    ['Dashboard', 'bi-speedometer2', '../../dashboard.php'],
    ['Data Siswa', 'bi-people', '../siswa/index.php'],
    ['Data Guru', 'bi-person-workspace', '../guru/index.php'],
    ['Data Wali Murid', 'bi-person-hearts', '../wali_murid/index.php'],
    ['Data Kelas', 'bi-building', '../kelas/index.php'], // <-- Link Data Kelas sudah diatur ke folder kelas
    ['Mata Pelajaran', 'bi-book', 'index.php'],
    ['Akun Pengguna', 'bi-person-lock', '../user/index.php'],
    ['Pengaturan Nilai', 'bi-gear', '../pengaturan_nilai/index.php'],
    ['Laporan', 'bi-file-earmark-text', '#']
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
    <title>Pilih Tingkat Kelas - Mata Pelajaran</title>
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
        
        .class-card {
            border: none; border-radius: 20px; background: #FFFFFF;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.05);
            text-decoration: none; display: block;
        }
        .class-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(15, 118, 110, 0.15);
            background-color: #F4FBF9;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand navbar-custom sticky-top px-3 py-2">
    <div class="container-fluid">
        <button class="btn btn-outline-teal d-lg-none me-2 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
            <i class="bi bi-list fs-4" style="color: #0F766E;"></i>
        </button>
        <span class="navbar-brand fw-bold" style="color: #0F766E;">Manajemen Mata Pelajaran</span>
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
                        <?php 
                        // Memastikan menu Mata Pelajaran yang aktif saat berada di halaman ini
                        $aktif = ($item[0] === 'Mata Pelajaran'); 
                        ?>
                        <li class="nav-item">
                            <a href="<?= $item[2] ?>" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu text-white' : 'text-white-50' ?>">
                                <i class="bi <?= $item[1] ?> me-3 fs-5"></i>
                                <span class="fw-medium"><?= $item[0] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <!-- Tombol Logout di bagian bawah sidebar -->
                <div class="mt-4 pt-3 mb-4">
                    <a href="../../logout.php" class="btn btn-outline-light w-100 rounded-3 py-2 d-flex align-items-center justify-content-center border-opacity-50">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </div>
            </div>
        </aside>

        <main class="col-12 col-lg-10 p-4 p-md-5">
            <div class="mb-4">
                <h3 class="fw-bold mb-1 text-dark">Pilih Tingkat Kelas</h3>
                <p class="text-muted mb-0">Silakan pilih tingkat kelas untuk mengelola daftar mata pelajarannya.</p>
            </div>

            <div class="row g-4">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <div class="col-md-4 col-sm-6">
                        <a href="detail.php?tingkat=<?= $i ?>" class="class-card p-4 text-center">
                            <div class="p-3 rounded-4 d-inline-block mb-3" style="background: #E6F4F1; color: #0F766E;">
                                <i class="bi bi-book-half fs-1"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-1">Kelas <?= $i ?></h4>
                            <p class="text-muted small mb-0">Kelola mata pelajaran tingkat <?= $i ?></p>
                            <div class="mt-3">
                                <span class="btn btn-sm btn-outline-teal rounded-pill px-4" style="color: #0F766E; border-color: #0F766E;">Kelola Mapel <i class="bi bi-arrow-right ms-1"></i></span>
                            </div>
                        </a>
                    </div>
                <?php endfor; ?>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>