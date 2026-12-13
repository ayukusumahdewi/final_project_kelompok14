<?php

class Auth
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function login($username, $password, $jenisLogin)
    {
auth
  
        // Mencari akun berdasarkan username
main
        $sql = "SELECT * FROM users
                WHERE username = :username
                AND status = 'aktif'
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':username' => $username
        ]);

        $user = $stmt->fetch();

auth

        // Memeriksa akun dan password
main
        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

auth

        // Mengambil seluruh peran pengguna
main
        $sqlRole = "SELECT r.kode_role, r.nama_role
                    FROM user_roles ur
                    JOIN roles r ON ur.id_role = r.id_role
                    WHERE ur.id_user = :id_user";

        $stmtRole = $this->conn->prepare($sqlRole);
        $stmtRole->execute([
            ':id_user' => $user['id_user']
        ]);

        $roles = $stmtRole->fetchAll();
        $kodeRoles = array_column($roles, 'kode_role');

auth

        // Memeriksa jenis login
main
        if ($jenisLogin === 'admin') {
            if (!in_array('admin', $kodeRoles)) {
                return false;
            }
            $peranAktif = 'admin';
auth

main
        } elseif ($jenisLogin === 'guru') {
            $peranGuru = [
                'guru_mapel',
                'wali_kelas',
                'kepala_sekolah'
            ];

            $peranTersedia = array_values(
                array_intersect($peranGuru, $kodeRoles)
            );

            if (empty($peranTersedia)) {
                return false;
            }
            $peranAktif = $peranTersedia[0];
auth

main
        } elseif ($jenisLogin === 'wali_murid') {
            if (!in_array('wali_murid', $kodeRoles)) {
                return false;
            }
            $peranAktif = 'wali_murid';
auth

main
        } else {
            return false;
        }

auth
  
        // Membuat session
main
        session_regenerate_id(true);

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['roles'] = $kodeRoles;
        $_SESSION['peran_aktif'] = $peranAktif;

        return true;
    }
}