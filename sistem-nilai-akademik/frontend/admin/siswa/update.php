<?php
session_start();
require_once '../../config/Database.php';
require_once '../../classes/Siswa.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die("Permintaan tidak valid.");
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$nis = trim($_POST['nis'] ?? '');
$nama = trim($_POST['nama_siswa'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';
$idKelas = filter_var($_POST['id_kelas'] ?? '', FILTER_VALIDATE_INT);

// 1. Tangkap id_wali dengan benar dari form
$idWali = !empty($_POST['id_wali']) ? filter_var($_POST['id_wali'], FILTER_VALIDATE_INT) : null;

if (!$id || $nis === '' || $nama === '' || !in_array($jk, ['L', 'P'], true) || !$idKelas) {
    die("Data tidak valid.");
}

// 2. Sertakan id_wali ke dalam array data
$data = [
    'nis' => $nis,
    'nisn' => trim($_POST['nisn'] ?? ''),
    'nama_siswa' => $nama,
    'jenis_kelamin' => $jk,
    'tempat_lahir' => trim($_POST['tempat_lahir'] ?? ''),
    'tanggal_lahir' => $_POST['tanggal_lahir'] ?? '',
    'alamat' => trim($_POST['alamat'] ?? ''),
    'id_kelas' => $idKelas,
    'id_wali' => $idWali // <-- Bagian ini sebelumnya tertinggal
];

try {
    $siswa = new Siswa();

    if (!$siswa->getById($id)) {
        header("Location: index.php");
        exit;
    }

    $siswa->update($id, $data);

    header("Location: index.php?pesan=" . urlencode("Data siswa berhasil diperbarui."));
    exit;

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        die("NIS atau NISN sudah digunakan.");
    }

    die("Terjadi kesalahan saat memperbarui data: " . $e->getMessage());
}