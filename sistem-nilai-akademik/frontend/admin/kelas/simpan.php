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

$namaKelas = trim($_POST['nama_kelas'] ?? '');
$idGuru = !empty($_POST['id_guru']) ? filter_var($_POST['id_guru'], FILTER_VALIDATE_INT) : null;

if ($namaKelas === '') {
    die("Nama kelas wajib diisi.");
}

$data = [
    'nama_kelas' => $namaKelas,
    'id_guru' => $idGuru
];

try {
    $kelasObj = new Kelas();
    $kelasObj->tambah($data);

    header("Location: index.php?pesan=" . urlencode("Data kelas berhasil ditambahkan."));
    exit;
} catch (PDOException $e) {
    die("Terjadi kesalahan: " . $e->getMessage());
}