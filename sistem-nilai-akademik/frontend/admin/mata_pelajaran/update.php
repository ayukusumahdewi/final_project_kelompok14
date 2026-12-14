<?php
session_start();
require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/MataPelajaran.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$kode = trim($_POST['kode_mapel'] ?? '');
$nama = trim($_POST['nama_mapel'] ?? '');
$tingkat = filter_var($_POST['tingkat'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $kode === '' || $nama === '' || !$tingkat) {
    die("Data tidak valid.");
}

$data = [
    'kode_mapel' => $kode,
    'nama_mapel' => $nama,
    'tingkat'    => $tingkat
];

try {
    $mapelObj = new MataPelajaran();
    $mapelObj->update($id, $data);
    header("Location: detail.php?tingkat=" . $tingkat . "&pesan=" . urlencode("Mata pelajaran berhasil diperbarui."));
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        die("Kode mata pelajaran sudah digunakan.");
    }
    die("Terjadi kesalahan: " . $e->getMessage());
}