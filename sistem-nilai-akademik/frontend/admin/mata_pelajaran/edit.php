<?php
session_start();
require_once __DIR__ . '/../../../backend/config/Database.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$database = new Database();
$db = $database->getConnection();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $db->prepare("SELECT * FROM pengaturan_nilai WHERE id_pengaturan = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        die("Permintaan tidak valid.");
    }

    $komponen = trim($_POST['komponen'] ?? '');
    $bobot = filter_var($_POST['bobot'] ?? '', FILTER_VALIDATE_INT);
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($komponen === '' || $bobot === false) {
        $error = "Komponen penilaian dan bobot (angka) wajib diisi dengan benar.";
    } else {
        try {
            $sql = "UPDATE pengaturan_nilai SET komponen = :komponen, bobot = :bobot, keterangan = :keterangan WHERE id_pengaturan = :id";
            $stmtUpdate = $db->prepare($sql);
            $stmtUpdate->execute([
                ':komponen'   => $komponen,
                ':bobot'      => $bobot,
                ':keterangan' => $keterangan,
                ':id'         => $id
            ]);

            header("Location: index.php?pesan=" . urlencode("Komponen nilai berhasil diperbarui."));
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
    <title>Edit Komponen Nilai - SchoolCare</title>
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css)" rel="stylesheet">
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css](https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css)" rel="stylesheet">
    <link href="[https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap)" rel="stylesheet">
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
                            <h3 class="fw-bold mb-1 text-dark">Edit Komponen Nilai</h3>
                            <p class="text-muted mb-0 small">Ubah nama komponen atau persentase bobot nilainya.</p>
                        </div>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger rounded-3"><?= e($error) ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <div class="mb-3">
                            <label class="form-label">Komponen Penilaian</label>
                            <input type="text" name="komponen" class="form-control" value="<?= e($data['komponen']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bobot (%)</label>
                            <input type="number" name="bobot" class="form-control" value="<?= e($data['bobot']) ?>" min="1" max="100" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Keterangan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="3"><?= e($data['keterangan']) ?></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-teal">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js)"></script>
</body>
</html>