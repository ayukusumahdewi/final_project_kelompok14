<?php

require_once __DIR__ . '/backend/config/Database.php';

$db = (new Database())->getConnection();

$akun = [
    [
        'nama'     => 'Administrator',
        'username' => 'admin',
        'password' => 'Admin123!',
        'role'     => 'admin'
    ],
    [
        'nama'     => 'Guru Matematika',
        'username' => 'gurumtk1',
        'password' => 'Guru123!',
        'role'     => 'guru_mapel'
    ],
    [
        'nama'     => 'Wali Murid',
        'username' => 'wali1',
        'password' => 'Wali123!',
        'role'     => 'wali_murid'
    ]
];

try {
    $db->beginTransaction();

    $berhasil = 0;

    foreach ($akun as $data) {
        // 1. Cek apakah username sudah ada biar tidak error kalau di-refresh
        $cekUser = $db->prepare("SELECT id_user FROM users WHERE username = :username LIMIT 1");
        $cekUser->execute([':username' => $data['username']]);
        if ($cekUser->fetch()) {
            continue;
        }

        // 2. Ambil id_role dari tabel roles
        $stmtRole = $db->prepare("SELECT id_role FROM roles WHERE kode_role = :role LIMIT 1");
        $stmtRole->execute([':role' => $data['role']]);
        $role = $stmtRole->fetch();

        if (!$role) {
            throw new Exception("Role '{$data['role']}' tidak ditemukan di tabel roles! Pastikan file sistem_nilai.sql sudah di-import.");
        }

        // 3. Insert akun ke tabel users dengan status aktif
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (nama, username, password, status)
                VALUES (:nama, :username, :password, 'aktif')";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':nama'     => $data['nama'],
            ':username' => $data['username'],
            ':password' => $passwordHash
        ]);

        $idUser = $db->lastInsertId();

        // 4. Hubungkan user dengan role-nya di tabel user_roles
        $stmtInsertRole = $db->prepare("INSERT INTO user_roles (id_user, id_role) VALUES (:id_user, :id_role)");
        $stmtInsertRole->execute([
            ':id_user' => $idUser,
            ':id_role' => $role['id_role']
        ]);

        $berhasil++;
    }

    $db->commit();

    if ($berhasil > 0) {
        echo "Berhasil membuat {$berhasil} akun percobaan! Silakan lanjut ke <a href='login.php'>login.php</a>.";
    } else {
        echo "Semua akun percobaan sudah ada di database. Langsung gas ke <a href='login.php'>login.php</a>.";
    }

} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
}