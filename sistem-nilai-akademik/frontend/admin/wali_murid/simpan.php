<?php
session_start();
require_once '../../config/Database.php';
require_once '../../classes/WaliMurid.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$nama = trim($_POST['nama_wali'] ?? '');
if ($nama === '') {
    die("Nama wali murid wajib diisi.");
}

$data = [
    'nama_wali' => $nama,
    'no_telepon' => trim($_POST['no_telepon'] ?? ''),
    'alamat' => trim($_POST['alamat'] ?? '')
];

try {
    $waliMurid = new WaliMurid();
    $waliMurid->tambah($data);

    header("Location: index.php?pesan=" . urlencode("Data wali murid berhasil ditambahkan."));
    exit;
} catch (PDOException $e) {
    die("Terjadi kesalahan: " . $e->getMessage());
}