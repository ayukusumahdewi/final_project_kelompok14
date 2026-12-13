<?php
session_start();
fitur_admin_guru

require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/Guru.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../../login.php");
    exit;
}

require_once '../../config/Database.php';
require_once '../../classes/Guru.php';
main

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

fitur_admin_guru
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
main
    die("Permintaan tidak valid.");
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
fitur_admin_guru

if ($id) {
    try {
        $guru = new Guru();
        $guru->hapus($id);
        header("Location: index.php?pesan=" . urlencode("Data guru berhasil dihapus."));
        exit;
    } catch (PDOException $e) {
        header("Location: index.php?pesan=" . urlencode("Gagal menghapus: Data guru masih terhubung dengan data kelas."));
        exit;
    }
}

header("Location: index.php");

if ($id) {
    $guru = new Guru();
    $guru->hapus($id);
}

header("Location: index.php?pesan=" . urlencode("Data guru berhasil dihapus."));
main
exit;