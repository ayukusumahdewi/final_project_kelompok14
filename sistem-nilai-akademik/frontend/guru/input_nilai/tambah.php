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

// Generate CSRF token jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Ambil daftar siswa untuk pilihan form
$daftarSiswa = [];
try {
    $daftarSiswa = $db->query("SELECT * FROM siswa")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $daftarSiswa = [];
}

// Ambil daftar mata pelajaran yang diampu guru ini
$daftarMapel = [];
try {
    $stmtMapel = $db->prepare("SELECT * FROM mata_pelajaran WHERE id_guru = :id_guru");
    $stmtMapel->execute([':id_guru' => $idGuruLogin]);
    $daftarMapel = $stmtMapel->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $daftarMapel = [];
}

// Proses form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Permintaan tidak valid.");
    }

    $idSiswa = filter_var($_POST['id_siswa'] ?? '', FILTER_VALIDATE_INT);
    $idMapel = filter_var($_POST['id_mapel'] ?? '', FILTER_VALIDATE_INT);
    $nilaiAkhir = filter_var($_POST['nilai_akhir'] ?? '', FILTER_VALIDATE_FLOAT);

    if (!$idSiswa || !$idMapel || $nilaiAkhir === false) {
        $error = "Semua field wajib diisi dengan benar.";
    } else {
        try {
            $sql = "INSERT INTO nilai (id_siswa, id_mapel, nilai_akhir) VALUES (:id_siswa, :id_mapel, :nilai_akhir)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':id_siswa'    => $idSiswa,
                ':id_mapel'    => $idMapel,
                ':nilai_akhir' => $nilaiAkhir
            ]);

            header("Location: index.php?pesan=" . urlencode("Nilai siswa berhasil ditambahkan."));
            exit;
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan database: " . $e->getMessage();
        }
    }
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
    <title>Input Nilai Baru - SchoolCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 p-md-5">
                <div class="card-body p-0">
                    <div class="d-flex align-items-center mb-4">
                        <div class="p-3 rounded-4 me-3" style="background: #E6F4F1; color: #0F766E;">
                            <i class="bi bi-pencil-square fs-3"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Input Nilai Siswa</h3>
                            <p class="text-muted mb-0 small">Masukkan nilai akhir siswa untuk mata pelajaran Anda.</p>
                        </div>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger rounded-3"><?= e($error) ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                        <div class="mb-3">
                            <label class="form-label">Pilih Siswa</label>
                            <select name="id_siswa" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php foreach ($daftarSiswa as $siswa): ?>
                                    <option value="<?= (int)$siswa['id_siswa'] ?>"><?= e($siswa['nama_lengkap']) ?> (NIS: <?= e($siswa['nis'] ?? '-') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mata Pelajaran</label>
                            <select name="id_mapel" class="form-select" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                <?php foreach ($daftarMapel as $mapel): ?>
                                    <option value="<?= (int)$mapel['id_mapel'] ?>"><?= e($mapel['nama_mapel']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Nilai Akhir</label>
                            <input type="number" step="0.01" name="nilai_akhir" class="form-control" placeholder="Contoh: 85.50" min="0" max="100" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-teal">Simpan Nilai</button>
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