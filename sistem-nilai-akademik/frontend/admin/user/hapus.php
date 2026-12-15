<?php
session_start();
require_once '../../../backend/config/Database.php';
require_once '../../../backend/classes/User.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

if ((int) $id === (int) ($_SESSION['id_user'] ?? 0)) {
    die("Anda tidak dapat menghapus akun yang sedang aktif digunakan.");
}

$userObj = new User();
$userObj->hapus($id);

header("Location: index.php?pesan=" . urlencode("Akun pengguna berhasil dihapus."));
exit;