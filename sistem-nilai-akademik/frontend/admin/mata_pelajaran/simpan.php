<?php
session_start();
require_once '../../config/Database.php';
require_once '../../classes/MataPelajaran.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$kode = trim($_POST['kode_mapel'] ?? '');
$nama = trim($_POST['nama_mapel'] ?? '');
$tingkat = filter_var($_POST['tingkat'] ?? '', FILTER_VALIDATE_INT);
$tingkatAsal = filter_var($_POST['tingkat_asal'] ?? '', FILTER_VALIDATE_INT);

if ($kode === '' || $nama === '' || !$tingkat) {
    die("Data tidak lengkap atau tidak valid.");
}

$data = [
    'kode_mapel' => $kode,
    'nama_mapel' => $nama,
    'tingkat'    => $tingkat
];

try {
    $mapelObj = new MataPelajaran();
    $mapelObj->tambah($data);

    // Jika berasal dari halaman detail tingkat tertentu, arahkan kembali ke detail tersebut
    if ($tingkatAsal) {
        header("Location: detail.php?tingkat=" . $tingkatAsal . "&pesan=" . urlencode("Mata pelajaran berhasil ditambahkan."));
    } else {
        header("Location: index.php?pesan=" . urlencode("Mata pelajaran berhasil ditambahkan."));
    }
    exit;

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        die("Kode mata pelajaran sudah terdaftar.");
    }
    die("Terjadi kesalahan: " . $e->getMessage());
}