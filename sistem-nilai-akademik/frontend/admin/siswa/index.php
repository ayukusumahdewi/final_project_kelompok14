<?php
session_start();
 fitur_admin
require_once '../../config/Database.php';
require_once '../../classes/Siswa.php';

// Pastikan hanya admin yang dapat mengakses

require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/Siswa.php';

 main
if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

 fitur_admin

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

 main
$siswa = new Siswa();
$dataSiswa = $siswa->getAll();

$nama = $_SESSION['nama'] ?? 'Admin';
 fitur_admin
$username = $_SESSION['username'] ?? '-';
$namaPeran = 'Administrator';

// Menu khusus admin agar sidebar konsisten

$namaPeran = 'Administrator';

 main
$menuAktif = [
    ['Dashboard', 'bi-speedometer2', '../../dashboard.php'],
    ['Data Siswa', 'bi-people', 'index.php'],
    ['Data Guru', 'bi-person-workspace', '../guru/index.php'],
    ['Data Wali Murid', 'bi-person-hearts', '../wali_murid/index.php'],
    ['Data Kelas', 'bi-building', '../kelas/index.php'],
    ['Mata Pelajaran', 'bi-book', '../mata_pelajaran/index.php'],
    ['Akun Pengguna', 'bi-person-lock', '../user/index.php'],
    ['Pengaturan Nilai', 'bi-gear', '../pengaturan_nilai/index.php'],
    ['Laporan', 'bi-file-earmark-text', '../laporan/index.php']
];

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
 fitur_admin


 main
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SchoolCare</title>
 fitur_admin

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background-color: #EBF4F1; color: #1F3832; }

        /* Sidebar Styling (Tosca Gelap) */
        .sidebar-container {
            background: linear-gradient(180deg, #0F766E 0%, #115E59 100%);
            min-height: 100vh;
            box-shadow: 4px 0 20px rgba(15, 118, 110, 0.08);
        }

        .brand-icon-box {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
            border-radius: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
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

        /* Navbar Styling */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(15, 118, 110, 0.1);
        }

        /* Card Modern Styling */
        .card {
            border: none;
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.05);
        }


    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css)" rel="stylesheet">
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css](https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css)" rel="stylesheet">
    <link href="[https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap)" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background-color: #EBF4F1; color: #1F3832; }
        .sidebar-container { background: linear-gradient(180deg, #0F766E 0%, #115E59 100%); min-height: 100vh; box-shadow: 4px 0 20px rgba(15, 118, 110, 0.08); }
        .brand-icon-box { width: 50px; height: 50px; background: rgba(255, 255, 255, 0.15); color: #FFFFFF; border-radius: 14px; display: flex; justify-content: center; align-items: center; font-size: 24px; }
        .nav-pills .nav-link:hover { background-color: rgba(255, 255, 255, 0.1); color: #FFFFFF !important; }
        .active-menu { background-color: #14B8A6 !important; box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3); }
        .navbar-custom { background: rgba(255, 255, 255, 0.85) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(15, 118, 110, 0.1); }
        .card { border: none; border-radius: 16px; background: #FFFFFF; box-shadow: 0 10px 30px rgba(15, 118, 110, 0.05); }
 main
        .btn-teal { background-color: #0F766E; color: #FFFFFF; }
        .btn-teal:hover { background-color: #115E59; color: #FFFFFF; }
    </style>
</head>
<body>

 fitur_admin
<!-- NAVBAR ATAS -->

 main
<nav class="navbar navbar-expand navbar-custom sticky-top px-3 py-2">
    <div class="container-fluid">
        <button class="btn btn-outline-teal d-lg-none me-2 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
            <i class="bi bi-list fs-4" style="color: #0F766E;"></i>
        </button>
 fitur_admin

        <span class="navbar-brand fw-bold" style="color: #0F766E;">
            Manajemen Data Siswa
        </span>

        <div class="ms-auto dropdown">
            <button class="btn btn-light rounded-pill px-3 py-1.5 border d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5" style="color: #0F766E;"></i>
                <span class="d-none d-sm-inline fw-semibold text-secondary"><?= htmlspecialchars($nama) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-2">
                <li><span class="dropdown-item-text small text-muted">Peran: <strong><?= $namaPeran ?></strong></span></li>

        <span class="navbar-brand fw-bold" style="color: #0F766E;">Manajemen Data Siswa</span>
        <div class="ms-auto dropdown">
            <button class="btn btn-light rounded-pill px-3 py-1.5 border d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5" style="color: #0F766E;"></i>
                <span class="d-none d-sm-inline fw-semibold text-secondary"><?= e($nama) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-2">
                <li><span class="dropdown-item-text small text-muted">Peran: <strong><?= e($namaPeran) ?></strong></span></li>
 main
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger rounded-3 py-2" href="../../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

 fitur_admin
<!-- SIDEBAR MOBILE -->

 main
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
                    <?php $aktif = ($item[0] === 'Data Siswa'); ?>
                    <li class="nav-item">
 fitur_admin
                        <a href="<?= $item[2] ?>" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu text-white' : 'text-white-50' ?>">
                            <i class="bi <?= $item[1] ?> me-3 fs-5"></i>
                            <span class="fw-medium"><?= $item[0] ?></span>

                        <a href="<?= e($item[2]) ?>" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu text-white' : 'text-white-50' ?>">
                            <i class="bi <?= e($item[1]) ?> me-3 fs-5"></i>
                            <span class="fw-medium"><?= e($item[0]) ?></span>
 main
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

 fitur_admin
<!-- LAYOUT UTAMA (SIDEBAR DESKTOP + KONTEN) -->
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR DESKTOP -->

<div class="container-fluid">
    <div class="row">
 main
        <aside class="col-lg-2 sidebar-container p-0 d-none d-lg-block sticky-top" style="height: 100vh; overflow-y: auto;">
            <div class="p-3 text-white">
                <div class="text-center mb-4 pt-3">
                    <div class="brand-icon-box mx-auto mb-2"><i class="bi bi-mortarboard-fill"></i></div>
                    <h5 class="fw-bold text-white mb-0">SchoolCare</h5>
                    <small class="text-white-50">Academic System</small>
                </div>
                <hr class="border-secondary opacity-50">
                <small class="text-white-50 fw-semibold px-2" style="font-size: 11px; letter-spacing: 1px;">MENU UTAMA</small>
 fitur_admin
                

 main
                <ul class="nav nav-pills flex-column gap-1 mt-2">
                    <?php foreach ($menuAktif as $item): ?>
                        <?php $aktif = ($item[0] === 'Data Siswa'); ?>
                        <li class="nav-item">
 fitur_admin
                            <a href="<?= $item[2] ?>" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu text-white' : 'text-white-50' ?>">
                                <i class="bi <?= $item[1] ?> me-3 fs-5"></i>
                                <span class="fw-medium"><?= $item[0] ?></span>

                            <a href="<?= e($item[2]) ?>" class="nav-link rounded-3 py-2.5 px-3 d-flex align-items-center <?= $aktif ? 'active-menu text-white' : 'text-white-50' ?>">
                                <i class="bi <?= e($item[1]) ?> me-3 fs-5"></i>
                                <span class="fw-medium"><?= e($item[0]) ?></span>
 main
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
 fitur_admin


 main
                <div class="mt-5 pt-4">
                    <a href="../../logout.php" class="btn btn-outline-light w-100 rounded-3 py-2 d-flex align-items-center justify-content-center border-opacity-50">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </div>
            </div>
        </aside>

 fitur_admin
        <!-- KONTEN UTAMA -->
        <main class="col-12 col-lg-10 p-4 p-md-5">


        <main class="col-12 col-lg-10 p-4 p-md-5">
 main
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h3 class="fw-bold mb-1 text-dark">Data Siswa</h3>
                    <p class="text-muted mb-0">Kelola informasi seluruh siswa terdaftar di sekolah.</p>
                </div>
                <div>
                    <a href="tambah.php" class="btn btn-teal rounded-3 px-3">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Siswa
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
                                    <th>Kelamin</th>
                                    <th>Kelas</th>
                                    <th>Wali Murid</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($dataSiswa) > 0): ?>
                                    <?php foreach ($dataSiswa as $no => $row): ?>
                                        <tr>
                                            <td><?= $no + 1 ?></td>
                                            <td class="fw-semibold"><?= e($row['nis']) ?></td>
                                            <td><?= e($row['nama_siswa']) ?></td>
                                            <td><?= $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                            <td><span class="badge bg-info bg-opacity-15 text-dark"><?= e($row['nama_kelas']) ?></span></td>
                                            <td><span class="text-secondary fw-medium"><?= e($row['nama_wali'] ?? '-') ?></span></td>
                                            <td><span class="badge bg-success bg-opacity-15 text-success">Aktif</span></td>
                                            <td>
                                                <a href="edit.php?id=<?= (int) $row['id_siswa'] ?>" class="btn btn-warning btn-sm rounded-2 text-white px-2">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="hapus.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                                    <input type="hidden" name="id" value="<?= (int) $row['id_siswa'] ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm rounded-2 px-2">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
 fitur_admin
                                
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada data siswa yang tersimpan.</td>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">Belum ada data siswa yang tersimpan.</td>
 main
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
 fitur_admin

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        </main>
    </div>
</div>

<script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js)"></script>
 main
</body>
</html>