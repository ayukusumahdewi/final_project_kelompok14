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

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$peran = $_POST['peran_aktif'] ?? '';

if (!$id || $nama === '' || $username === '' || !in_array($peran, ['admin', 'guru', 'wali'], true)) {
    die("Data tidak valid.");
}

$data = [
    'nama' => $nama,
    'username' => $username,
    'password' => $password,
    'peran_aktif' => $peran
];

try {
    $userObj = new User();
    $userObj->update($id, $data);
<<<<<<< HEAD
=======

>>>>>>> fitur_admin_mata_pelajaran
    header("Location: index.php?pesan=" . urlencode("Akun pengguna berhasil diperbarui."));
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        die("Username sudah digunakan.");
    }
    die("Terjadi kesalahan: " . $e->getMessage());
}