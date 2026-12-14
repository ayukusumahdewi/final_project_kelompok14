<?php
session_start();
<<<<<<< HEAD
require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/User.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}
=======
require_once '../../config/Database.php';
require_once '../../classes/User.php';
>>>>>>> fitur_admin_mata_pelajaran

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

<<<<<<< HEAD
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
=======
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
>>>>>>> fitur_admin_mata_pelajaran
    die("Permintaan tidak valid.");
}

$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$peran = $_POST['peran_aktif'] ?? '';

if ($nama === '' || $username === '' || $password === '' || !in_array($peran, ['admin', 'guru', 'wali'], true)) {
    die("Data tidak lengkap atau tidak valid.");
}

$data = [
    'nama' => $nama,
    'username' => $username,
    'password' => $password,
    'peran_aktif' => $peran
];

try {
    $userObj = new User();
    $userObj->tambah($data);
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
    header("Location: index.php?pesan=" . urlencode("Akun pengguna berhasil ditambahkan."));
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        die("Username sudah terdaftar.");
    }
    die("Terjadi kesalahan: " . $e->getMessage());
}