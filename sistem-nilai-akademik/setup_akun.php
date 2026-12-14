<?php

require_once __DIR__ . "/../backend/config/Database.php";

$db = (new Database())->getConnection();

$akun = [
    [
        'nama' => 'Administrator',
        'username' => 'admin',
        'password' => 'Admin123!',
        'role' => 'admin'
    ],
    [
        'nama' => 'Guru Matematika',
        'username' => 'gurumtk1',
        'password' => 'Guru123!',
        'role' => 'guru_mapel'
    ],
    [
        'nama' => 'Wali Murid',
        'username' => 'wali1',
        'password' => 'Wali123!',
        'role' => 'wali_murid'
    ]
];

try {
    $db->beginTransaction();

    foreach ($akun as $data) {
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (nama, username, password)
                VALUES (:nama, :username, :password)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':nama' => $data['nama'],
            ':username' => $data['username'],
            ':password' => $passwordHash
        ]);

        $idUser = $db->lastInsertId();

        $sqlRole = "SELECT id_role FROM roles WHERE kode_role = :role";
        $stmtRole = $db->prepare($sqlRole);
        $stmtRole->execute([':role' => $data['role']]);
        $role = $stmtRole->fetch();

        if ($role) {
            $sqlInsertRole = "INSERT INTO user_roles (id_user, id_role)
                              VALUES (:id_user, :id_role)";
            $stmtInsert = $db->prepare($sqlInsertRole);
            $stmtInsert->execute([
                ':id_user' => $idUser,
                ':id_role' => $role['id_role']
            ]);
        }
    }

    $db->commit();
    echo "Akun percobaan dengan username berhasil dibuat!";
} catch (PDOException $e) {
    $db->rollBack();
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
}