<?php
session_start();
require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/User.php';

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
if ($id && $id != $_SESSION['id_user']) {
    $userObj = new User();
    $userObj->hapus($id);
}

header("Location: index.php?pesan=" . urlencode("Akun pengguna berhasil dihapus."));
exit;