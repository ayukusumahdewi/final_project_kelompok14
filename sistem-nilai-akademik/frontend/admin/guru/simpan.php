<?php
session_start();
require_once '../../config/Database.php';
require_once '../../classes/Guru.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$nip = trim($_POST['nip'] ?? '');
$nama = trim($_POST['nama_guru'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';

if ($nip === '' || $nama === '' || !in_array($jk, ['L', 'P'], true)) {
    die("Data belum lengkap atau tidak valid.");
}

$data = [
    'nip' => $nip,
    'nama_guru' => $nama,
    'jenis_kelamin' => $jk,
    'no_telepon' => trim($_POST['no_telepon'] ?? ''),
    'alamat' => trim($_POST['alamat'] ?? '')
];

try {
    $guru = new Guru();
    $guru->tambah($data);

    header("Location: index.php?pesan=" . urlencode("Data guru berhasil ditambahkan."));
    exit;

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        die("NIP guru sudah terdaftar di sistem.");
    }
    die("Terjadi kesalahan pada database: " . $e->getMessage());
}