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
$namaKelas = trim($_POST['nama_kelas'] ?? '');
$idGuru = !empty($_POST['id_guru']) ? filter_var($_POST['id_guru'], FILTER_VALIDATE_INT) : null;

if (!$id || $namaKelas === '') {
    die("Data tidak valid.");
}

$data = [
    'nama_kelas' => $namaKelas,
    'id_guru' => $idGuru
];

try {
    $kelasObj = new Kelas();
    $kelasObj->update($id, $data);

    header("Location: index.php?pesan=" . urlencode("Data kelas berhasil diperbarui."));
    exit;
} catch (PDOException $e) {
    die("Terjadi kesalahan: " . $e->getMessage());
}