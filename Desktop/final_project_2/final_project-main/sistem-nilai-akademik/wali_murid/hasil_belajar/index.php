<?php
session_start();
require_once '../../config/Database.php';

// Pastikan yang login adalah wali murid
if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'wali_murid') {
    header("Location: ../../login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

$idWaliLogin = $_SESSION['id_user'];
$nama = $_SESSION['nama'] ?? 'Wali Murid';
$namaPeran = 'Wali Murid';

$menuAktif = [
    ['Dashboard', 'bi-speedometer2', '../../dashboard.php'],
    ['Profil Anak', 'bi-person', '../profil_anak/index.php'],
    ['Nilai Akademik', 'bi-journal-check', '../nilai_akademik/index.php'],
    ['Hasil Belajar', 'bi-graph-up', 'index.php'],
    ['Cetak Laporan', 'bi-printer', '../cetak_laporan/index.php']
];

// Ambil ringkasan statistik nilai anak (rata-rata, jumlah mapel, dll)
$statistik = [
    'rata_rata' => 0,
    'total_mapel' => 0,
    'nama_anak' => '-'
];

try {
    // Ambil data anak dulu
    $stmtAnak = $db->prepare("SELECT * FROM siswa WHERE id_wali = :id_wali");
    $stmtAnak->execute([':id_wali' => $idWaliLogin]);
    $dataAnak = $stmtAnak->fetch(PDO::FETCH_ASSOC);

    if ($dataAnak) {
        $statistik['nama_anak'] = $dataAnak['nama_lengkap'];
        $idSiswa = $dataAnak['id_siswa'];

        // Hitung rata-rata dan total mapel yang sudah dinilai
        $stmtStat = $db->prepare("SELECT AVG(nilai_akhir) as rata, COUNT(*) as total FROM nilai WHERE id_siswa = :id_siswa");
        $stmtStat->execute([':id_siswa' => $idSiswa]);
        $res = $stmtStat->fetch(PDO::FETCH_ASSOC);

        if ($res) {
            $statistik['rata_rata'] = round($res['rata'] ?? 0, 2);
            $statistik['total_mapel'] = $res['total'] ?? 0;
        }
    }
} catch (PDOException $e) {
    // Jika tabel belum lengkap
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
    <title>Hasil Belajar Anak - SchoolCare</title>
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
        .icon-box { width: 48px; height: 48px; background: #E6F4F1; color: #0F766E; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand navbar-custom sticky-top px-3 py-2">
    <div class="container-fluid">
        <button class="btn btn-outline-teal d-lg-none me-2 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
            <i class="bi bi-list fs-4" style="color: #0F766E;"></i>
        </button>
        <span class="navbar-brand fw-bold" style="color: #0F766E;">Hasil Belajar Anak</span>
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
                        <?php $aktif = ($item[0] === 'Hasil Belajar'); ?>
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
            <div class="mb-4">
                <h3 class="fw-bold mb-1 text-dark">Ringkasan Hasil Belajar</h3>
                <p class="text-muted mb-0">Analisis performa akademik anak: <strong><?= e($statistik['nama_anak']) ?></strong></p>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card p-4 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box"><i class="bi bi-award"></i></div>
                            <div>
                                <h6 class="text-muted mb-1 small">Rata-rata Nilai Keseluruhan</h6>
                                <h3 class="fw-bold text-dark mb-0"><?= $statistik['rata_rata'] ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-4 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box"><i class="bi bi-journal-bookmark"></i></div>
                            <div>
                                <h6 class="text-muted mb-1 small">Total Mata Pelajaran Dinilai</h6>
                                <h3 class="fw-bold text-dark mb-0"><?= $statistik['total_mapel'] ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-3">Catatan Perkembangan</h5>
                    <p class="text-muted">
                        Performa akademik anak Anda secara umum terpantau stabil. Pastikan untuk terus mendampingi proses belajar di rumah serta memantau perkembangan nilai secara berkala melalui menu Nilai Akademik.
                    </p>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>