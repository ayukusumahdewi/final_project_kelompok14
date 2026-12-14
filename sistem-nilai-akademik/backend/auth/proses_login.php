<?php
 fitur_admin
 HEAD

HEAD

fitur/wali_murid
75f81c1375f8ee1a5776eace4d1fd11cfe4ce87c
 main


 fitur_admin_mata_pelajaran
session_start();

require_once "../config/Database.php";
require_once "../classes/Auth.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 HEAD
    header("Location: ../../login.php");

    header("Location: ../login.php");
 fitur_admin_mata_pelajaran
    exit;
}

if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    $_SESSION['pesan_error'] = "Permintaan tidak valid. Silakan coba lagi.";
 HEAD
    header("Location: ../../login.php");

    header("Location: ../login.php");
 fitur_admin_mata_pelajaran
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$jenisLogin = $_POST['jenis_login'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['pesan_error'] = "Username dan password wajib diisi.";
 HEAD
    header("Location: ../../login.php");

    header("Location: ../login.php");
 fitur_admin_mata_pelajaran
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();

    $auth = new Auth($db);

    if ($auth->login($username, $password, $jenisLogin)) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
 HEAD
        header("Location: ../../dashboard.php");
        exit;
    } else {
        $_SESSION['pesan_error'] = "Login gagal! Periksa username dan password anda.";
        header("Location: ../../login.php");

        header("Location: ../dashboard.php");
        exit;
    } else {
        $_SESSION['pesan_error'] = "Login gagal! Periksa username dan password anda.";
        header("Location: ../login.php");
 fitur_admin_mata_pelajaran
        exit;
    }
backend

} catch (PDOException $e) {
    $_SESSION['pesan_error'] = "DEBUG ERROR: " . $e->getMessage();
 HEAD
    header("Location: ../../login.php");

    header("Location: ../login.php");
 fitur_admin_mata_pelajaran
    exit;

HEAD


session_start();

require_once "../config/Database.php";
require_once "../classes/Auth.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    $_SESSION['pesan_error'] = "Permintaan tidak valid. Silakan coba lagi.";
    header("Location: ../login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$jenisLogin = $_POST['jenis_login'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['pesan_error'] = "Username dan password wajib diisi.";
    header("Location: ../login.php");
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();

    $auth = new Auth($db);

    if ($auth->login($username, $password, $jenisLogin)) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header("Location: ../dashboard.php");
        exit;
    } else {
        $_SESSION['pesan_error'] = "Login gagal! Periksa username dan password anda.";
        header("Location: ../login.php");
        exit;
    }

} catch (PDOException $e) {
    $_SESSION['pesan_error'] = "DEBUG ERROR: " . $e->getMessage();
    header("Location: ../login.php");
    exit;
main
75f81c1375f8ee1a5776eace4d1fd11cfe4ce87c
main
}