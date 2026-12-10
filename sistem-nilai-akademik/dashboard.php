<?php
session_start();

// 1. CEK LOGIN
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

// 2. KONEKSI DATABASE & HITUNG STATISTIK REAL-TIME
require_once __DIR__ . '/backend/config/Database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Hitung Total Siswa
    $stmtSiswa = $db->query("SELECT COUNT(*) FROM siswa");
    $totalSiswa = $stmtSiswa->fetchColumn();

    // Hitung Total Kelas
    $stmtKelas = $db->query("SELECT COUNT(*) FROM kelas");
    $totalKelas = $stmtKelas->fetchColumn();

    // Hitung Total Guru
    $totalGuru = 0;
    try {
        $stmtGuru = $db->query("SELECT COUNT(*) FROM guru");
        $totalGuru = $stmtGuru->fetchColumn();
    } catch (PDOException $e) {
        $totalGuru = 0;
    }

    // Hitung Total Mata Pelajaran
    $totalMapel = 0;
    try {
        $stmtMapel = $db->query("SELECT COUNT(*) FROM mata_pelajaran");
        $totalMapel = $stmtMapel->fetchColumn();
    } catch (PDOException $e) {
        $totalMapel = 0;
    }

} catch (Exception $e) {
    $totalSiswa = 0;
    $totalKelas = 0;
    $totalGuru = 0;
    $totalMapel = 0;
}

// 3. DAFTAR PERAN
$daftarPeran = [
    'admin'          => 'Administrator',
    'guru_mapel'     => 'Guru Mata Pelajaran',
    'wali_kelas'     => 'Wali Kelas',
    'kepala_sekolah' => 'Kepala Sekolah',
    'wali_murid'     => 'Wali Murid'
];

$peranAktif = $_SESSION['peran_aktif'] ?? '';

if (!isset($daftarPeran[$peranAktif])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'] ?? 'Pengguna';
$username = $_SESSION['username'] ?? '-';
$namaPeran = $daftarPeran[$peranAktif];

// 4. MENU BERDASARKAN PERAN (Sudah diarahkan ke folder frontend/)
$daftarMenu = [

    'admin' => [
        ['Dashboard', 'bi-speedometer2', 'dashboard.php'],
        ['Data Siswa', 'bi-people', 'frontend/admin/siswa/index.php'],
        ['Data Guru', 'bi-person-workspace', 'frontend/admin/guru/index.php'],
        ['Data Wali Murid', 'bi-person-hearts', 'frontend/admin/wali_murid/index.php'],
        ['Data Kelas', 'bi-building', 'frontend/admin/kelas/index.php'],
        ['Mata Pelajaran', 'bi-book', 'frontend/admin/mata_pelajaran/index.php'],
        ['Akun Pengguna', 'bi-person-lock', 'frontend/admin/user/index.php'],
        ['Pengaturan Nilai', 'bi-gear', 'frontend/admin/pengaturan_nilai/index.php'],
        ['Laporan', 'bi-file-earmark-text', 'frontend/admin/laporan/index.php']
    ],

    'guru_mapel' => [
        ['Dashboard', 'bi-speedometer2', 'dashboard.php'],
        ['Mata Pelajaran Saya', 'bi-book', 'frontend/guru/mata_pelajaran/index.php'],
        ['Kelas yang Diajar', 'bi-building', 'frontend/guru/kelas_ajar/index.php'],
        ['Data Siswa', 'bi-people', 'frontend/guru/siswa/index.php'],
        ['Input Nilai', 'bi-pencil-square', 'frontend/guru/input_nilai/index.php'],
        ['Rekap Nilai', 'bi-file-earmark-bar-graph', 'frontend/guru/rekap_nilai/index.php']
    ],

    'wali_kelas' => [
        ['Dashboard', 'bi-speedometer2', 'dashboard.php'],
        ['Data Siswa Kelas', 'bi-people', '#'],
        ['Rekap Nilai Siswa', 'bi-journal-check', '#'],
        ['Pemantauan Akademik', 'bi-graph-up', '#'],
        ['Laporan Kelas', 'bi-file-earmark-text', '#']
    ],

    'kepala_sekolah' => [
        ['Dashboard', 'bi-speedometer2', 'dashboard.php'],
        ['Ringkasan Akademik', 'bi-bar-chart', '#'],
        ['Rekap Nilai Sekolah', 'bi-journal-text', '#'],
        ['Rekap Nilai Kelas', 'bi-building', '#'],
        ['Laporan Akademik', 'bi-file-earmark-text', '#']
    ],

    'wali_murid' => [
        ['Dashboard', 'bi-speedometer2', 'dashboard.php'],
        ['Profil Anak', 'bi-person', 'frontend/wali_murid/profil_anak/index.php'],
        ['Nilai Akademik', 'bi-journal-check', 'frontend/wali_murid/nilai_akademik/index.php'],
        ['Hasil Belajar', 'bi-graph-up', 'frontend/wali_murid/hasil_belajar/index.php'],
        ['Cetak Laporan', 'bi-printer', 'frontend/wali_murid/cetak_laporan/index.php']
    ]

];

$menuAktif = $daftarMenu[$peranAktif];


// 5. FUNGSI SIDEBAR
function tampilSidebar($menu, $peranAktif)
{
    ?>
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
            <?php foreach ($menu as $item): ?>
                <?php
                $namaMenu = $item[0];
                $ikonMenu = $item[1];
                $linkMenu = $item[2] ?? '#';

                $currentFile = basename($_SERVER['PHP_SELF']);
                $aktif = false;
                
                if ($namaMenu === 'Dashboard' && $currentFile === 'dashboard.php') {
                    $aktif = true;
                } elseif ($namaMenu === 'Data Siswa' && strpos($_SERVER['REQUEST_URI'], 'siswa') !== false) {
                    $aktif = true;
                } elseif ($namaMenu === 'Data Guru' && strpos($_SERVER['REQUEST_URI'], 'guru') !== false) {
                    $aktif = true;
                } elseif ($namaMenu === 'Data Wali Murid' && strpos($_SERVER['REQUEST_URI'], 'wali_murid') !== false) {
                    $aktif = true;
                } elseif ($namaMenu === 'Data Kelas' && strpos($_SERVER['REQUEST_URI'], 'kelas') !== false) {
                    $aktif = true;
                } elseif ($namaMenu === 'Mata Pelajaran' && strpos($_SERVER['REQUEST_URI'], 'mata_pelajaran') !== false) {
                    $aktif = true;
                } elseif ($namaMenu === 'Akun Pengguna' && strpos($_SERVER['REQUEST_URI'], 'user') !== false) {
                    $aktif = true;
                }
                ?>
                <li class="nav-item">
                    <a href="<?= $linkMenu ?>"
                       class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu text-white' : 'text-white-50' ?>">
                        <i class="bi <?= $ikonMenu ?> me-3 fs-5"></i>
                        <span class="fw-medium"><?= htmlspecialchars($namaMenu) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="mt-5 pt-4">
            <a href="logout.php"
               class="btn btn-outline-light w-100 rounded-3 py-2 d-flex align-items-center justify-content-center border-opacity-50">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </div>
    <?php
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SchoolCare</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font (Poppins) -->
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
            border: none; border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.05);
            transition: transform 0.2s ease;
        }

        .card:hover { transform: translateY(-2px); }

        .icon-card-box {
            width: 52px; height: 52px;
            background: #E6F4F1; color: #0F766E;
            border-radius: 14px; display: flex;
            align-items: center; justify-content: center;
        }

        .alert-primary-custom {
            background-color: #E6F4F1; color: #0F766E;
            border-left: 4px solid #0F766E; border-radius: 12px;
        }

        .badge-role {
            background-color: #14B8A6; color: #FFFFFF;
            font-weight: 500; padding: 6px 14px; border-radius: 20px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand navbar-custom sticky-top px-3 py-2">
    <div class="container-fluid">
        <button class="btn d-lg-none me-2 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
            <i class="bi bi-list fs-4" style="color: #0F766E;"></i>
        </button>

        <span class="navbar-brand fw-bold" style="color: #0F766E;">Dashboard Utama</span>

        <div class="ms-auto dropdown">
            <button class="btn btn-light rounded-pill px-3 py-1.5 border d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5" style="color: #0F766E;"></i>
                <span class="d-none d-sm-inline fw-semibold text-secondary"><?= htmlspecialchars($nama) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-2">
                <li><span class="dropdown-item-text small text-muted">Peran: <strong><?= htmlspecialchars($namaPeran) ?></strong></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger rounded-3 py-2" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- SIDEBAR MOBILE -->
<div class="offcanvas offcanvas-start sidebar-container d-lg-none border-0" tabindex="-1" id="sidebarMobile">
    <div class="offcanvas-header border-bottom border-secondary opacity-50">
        <h5 class="offcanvas-title fw-bold text-white">Navigasi Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <?php tampilSidebar($menuAktif, $peranAktif); ?>
    </div>
</div>

<!-- LAYOUT UTAMA -->
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR DESKTOP -->
        <aside class="col-lg-2 sidebar-container p-0 d-none d-lg-block sticky-top" style="height: 100vh; overflow-y: auto;">
            <?php tampilSidebar($menuAktif, $peranAktif); ?>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="col-12 col-lg-10 p-4 p-md-5">

            <div class="mb-4">
                <h3 class="fw-bold text-dark mb-1">Halo, <?= htmlspecialchars($nama) ?>! 👋</h3>
                <p class="text-muted mb-0">Berikut adalah ringkasan sistem informasi untuk peran <strong><?= htmlspecialchars($namaPeran) ?></strong>.</p>
            </div>

            <div class="alert alert-primary-custom d-flex align-items-center p-3 mb-4 shadow-sm">
                <i class="bi bi-shield-check fs-4 me-3"></i>
                <div>Kamu sedang aktif masuk sebagai: <strong><?= htmlspecialchars($namaPeran) ?></strong>. Menu pada sidebar telah disesuaikan secara otomatis.</div>
            </div>

            <!-- KARTU RINGKASAN STATISTIK -->
            <div class="row g-3 mb-4">
                <?php
                $kartu = [
                    ['judul' => 'Total Siswa', 'jumlah' => $totalSiswa, 'icon' => 'bi-people-fill'],
                    ['judul' => 'Total Guru', 'jumlah' => $totalGuru, 'icon' => 'bi-person-workspace'],
                    ['judul' => 'Total Kelas', 'jumlah' => $totalKelas, 'icon' => 'bi-building'],
                    ['judul' => 'Mata Pelajaran', 'jumlah' => $totalMapel, 'icon' => 'bi-book-fill']
                ];

                foreach ($kartu as $item):
                ?>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 p-3">
                        <div class="card-body p-2 d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small fw-medium mb-1"><?= $item['judul'] ?></p>
                                <h3 class="fw-bold mb-0 text-dark"><?= $item['jumlah'] ?></h3>
                            </div>
                            <div class="icon-card-box">
                                <i class="bi <?= $item['icon'] ?> fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row g-4">
                <div class="col-12 col-xl-8">
                    <div class="card h-100 p-3">
                        <div class="card-body p-3">
                            <h5 class="fw-bold mb-3 text-dark">
                                <i class="bi bi-info-circle me-2" style="color: #0F766E;"></i> Informasi Akademik
                            </h5>
                            <p class="text-muted">Panel informasi akademik ini menampilkan rekapitulasi data siswa dan kelas secara langsung dari database.</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="card h-100 p-3 text-center">
                        <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                            <div class="mb-3" style="color: #0F766E;">
                                <i class="bi bi-person-circle" style="font-size: 60px;"></i>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($nama) ?></h6>
                            <span class="badge badge-role mb-3"><?= htmlspecialchars($namaPeran) ?></span>
                            <hr class="w-100 opacity-25 my-2">
                            <div class="text-start w-100 px-2 mt-2">
                                <small class="text-muted d-block">Username Akun</small>
                                <span class="fw-semibold text-dark"><?= htmlspecialchars($username) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="text-center text-muted mt-5 pt-3 border-top opacity-75">
                <small>© 2026 SchoolCare • Sistem Informasi Nilai Akademik Siswa</small>
            </footer>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>