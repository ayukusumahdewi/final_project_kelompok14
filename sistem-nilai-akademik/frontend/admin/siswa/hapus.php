<?php
require_once '../../includes/auth_admin.php';
require_once '../../classes/Siswa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$siswa = new Siswa();
$siswa->hapus($id);

header("Location: index.php?pesan=" . urlencode("Data siswa berhasil dihapus."));
exit;