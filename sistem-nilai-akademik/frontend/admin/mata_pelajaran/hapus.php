<?php
session_start();
require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/MataPelajaran.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$tingkatAsal = filter_var($_POST['tingkat_asal'] ?? '', FILTER_VALIDATE_INT);

if ($id) {
    $mapelObj = new MataPelajaran();
    $mapelObj->hapus($id);
}

if ($tingkatAsal) {
    header("Location: detail.php?tingkat=" . $tingkatAsal . "&pesan=" . urlencode("Mata pelajaran berhasil dihapus."));
} else {
    header("Location: index.php?pesan=" . urlencode("Mata pelajaran berhasil dihapus."));
}
exit;