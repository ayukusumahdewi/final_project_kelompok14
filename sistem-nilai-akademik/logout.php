<?php

session_start();

// Kosongkan semua variabel session
$_SESSION = [];

// Hapus cookie session di browser biar bersih total
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hancurkan session dan arahkan balik ke login
session_destroy();

header("Location: login.php");
exit;