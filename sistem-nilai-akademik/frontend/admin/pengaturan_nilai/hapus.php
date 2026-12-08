<?php
session_start();
require_once '../../config/Database.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    try {
        $database = new Database();
        $db = $database->getConnection();

        $stmt = $db->prepare("DELETE FROM pengaturan_nilai WHERE id_pengaturan = :id");
        $stmt->execute([':id' => $id]);

        header("Location: index.php?pesan=" . urlencode("Komponen nilai berhasil dihapus."));
        exit;
    } catch (PDOException $e) {
        die("Gagal menghapus data: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}