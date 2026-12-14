<?php
session_start();

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../classes/Auth.php";

$loginUrl = "../../frontend/login.php";
$dashboardUrl = "../../frontend/dashboard.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . $loginUrl);
    exit;
}

if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    $_SESSION['pesan_error'] = "Permintaan tidak valid. Silakan coba lagi.";
    header("Location: " . $loginUrl);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$jenisLogin = $_POST['jenis_login'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['pesan_error'] = "Username dan password wajib diisi.";
    header("Location: " . $loginUrl);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();

    $auth = new Auth($db);

    if ($auth->login($username, $password, $jenisLogin)) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header("Location: " . $dashboardUrl);
        exit;
    } else {
        $_SESSION['pesan_error'] = "Login gagal! Periksa username, password, dan peran anda.";
        header("Location: " . $loginUrl);
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['pesan_error'] = "Terjadi kesalahan sistem: " . $e->getMessage();
    header("Location: " . $loginUrl);
    exit;
}