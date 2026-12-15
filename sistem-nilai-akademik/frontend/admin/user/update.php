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

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$kodeRole = trim($_POST['kode_role'] ?? '');

$roleValid = ['admin', 'guru_mapel', 'wali_kelas', 'kepala_sekolah', 'wali_murid'];

if (!$id || $nama === '' || $username === '' || !in_array($kodeRole, $roleValid, true)) {
    die("Data tidak valid.");
}

try {
    $userObj = new User();
    $userObj->update($id, [
        'nama'      => $nama,
        'username'  => $username,
        'password'  => $password,
        'kode_role' => $kodeRole
    ]);

    header("Location: index.php?pesan=" . urlencode("Akun pengguna berhasil diperbarui."));
    exit;
} catch (Exception $e) {
    if ($e instanceof PDOException && $e->getCode() === '23000') {
        die("Username sudah digunakan akun lain.");
    }
    die("Terjadi kesalahan: " . htmlspecialchars($e->getMessage()));
}