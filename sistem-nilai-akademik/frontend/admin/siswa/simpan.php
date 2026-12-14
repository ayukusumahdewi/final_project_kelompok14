<?php
session_start();
 fitur_admin
require_once '../../config/Database.php';
require_once '../../classes/Siswa.php';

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
    die("Permintaan tidak valid (CSRF token mismatch).");
}

$nis = trim($_POST['nis'] ?? '');
$nama = trim($_POST['nama_siswa'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';
$idKelas = filter_var($_POST['id_kelas'] ?? '', FILTER_VALIDATE_INT);
 fitur_admin
// Tangkap id_wali (bisa kosong/null jika tidak dipilih)

 main
$idWali = !empty($_POST['id_wali']) ? filter_var($_POST['id_wali'], FILTER_VALIDATE_INT) : null;

if ($nis === '' || $nama === '' || !in_array($jk, ['L', 'P'], true) || !$idKelas) {
    die("Data belum lengkap atau tidak valid.");
}

$data = [
    'nis' => $nis,
    'nisn' => trim($_POST['nisn'] ?? ''),
    'nama_siswa' => $nama,
    'jenis_kelamin' => $jk,
    'tempat_lahir' => trim($_POST['tempat_lahir'] ?? ''),
    'tanggal_lahir' => $_POST['tanggal_lahir'] ?? '',
    'alamat' => trim($_POST['alamat'] ?? ''),
    'id_kelas' => $idKelas,
 fitur_admin
    'id_wali' => $idWali // Masukkan ke array data

    'id_wali' => $idWali
 main
];

try {
    $siswa = new Siswa();
    $siswa->tambah($data);
 fitur_admin

    header("Location: index.php?pesan=" . urlencode("Data siswa berhasil ditambahkan."));
    exit;


    header("Location: index.php?pesan=" . urlencode("Data siswa berhasil ditambahkan."));
    exit;
 main
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        die("NIS atau NISN sudah terdaftar di sistem.");
    }
    die("Terjadi kesalahan pada database: " . $e->getMessage());
}