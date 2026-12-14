<?php
session_start();
 fitur_admin
require_once '../../config/Database.php';
require_once '../../classes/Siswa.php';

require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/Siswa.php';
 main

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

 fitur_admin
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
 main
    die("Permintaan tidak valid.");
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$nis = trim($_POST['nis'] ?? '');
$nama = trim($_POST['nama_siswa'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';
$idKelas = filter_var($_POST['id_kelas'] ?? '', FILTER_VALIDATE_INT);
 fitur_admin

// 1. Tangkap id_wali dengan benar dari form

 main
$idWali = !empty($_POST['id_wali']) ? filter_var($_POST['id_wali'], FILTER_VALIDATE_INT) : null;

if (!$id || $nis === '' || $nama === '' || !in_array($jk, ['L', 'P'], true) || !$idKelas) {
    die("Data tidak valid.");
}

 fitur_admin
// 2. Sertakan id_wali ke dalam array data

 main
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
    'id_wali' => $idWali // <-- Bagian ini sebelumnya tertinggal

    'id_wali' => $idWali
 main
];

try {
    $siswa = new Siswa();
 fitur_admin


 main
    if (!$siswa->getById($id)) {
        header("Location: index.php");
        exit;
    }
 fitur_admin

    $siswa->update($id, $data);

    header("Location: index.php?pesan=" . urlencode("Data siswa berhasil diperbarui."));
    exit;


    $siswa->update($id, $data);
    header("Location: index.php?pesan=" . urlencode("Data siswa berhasil diperbarui."));
    exit;
 main
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        die("NIS atau NISN sudah digunakan.");
    }
 fitur_admin

=======
 main
    die("Terjadi kesalahan saat memperbarui data: " . $e->getMessage());
}