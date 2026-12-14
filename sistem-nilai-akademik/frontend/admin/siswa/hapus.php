<?php
 fitur_admin
require_once '../../includes/auth_admin.php';
require_once '../../classes/Siswa.php';

session_start();
require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/Siswa.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}
 main

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

 fitur_admin
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
 main
    die("Permintaan tidak valid.");
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
 fitur_admin

if (!$id) {
    header("Location: index.php");
    exit;
}

$siswa = new Siswa();
$siswa->hapus($id);


if ($id) {
    $siswa = new Siswa();
    $siswa->hapus($id);
}

 main
header("Location: index.php?pesan=" . urlencode("Data siswa berhasil dihapus."));
exit;