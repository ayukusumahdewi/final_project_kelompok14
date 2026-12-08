<?php
session_start();
require_once '../../config/Database.php';
require_once '../../classes/Kelas.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
if ($id) {
    $kelasObj = new Kelas();
    $kelasObj->hapus($id);
}

header("Location: index.php?pesan=" . urlencode("Data kelas berhasil dihapus."));
exit;