<?php

require_once __DIR__ . '/../config/Database.php';

class User
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $sql = "SELECT u.id_user, u.nama, u.username, u.status, u.created_at,
                       GROUP_CONCAT(r.nama_role SEPARATOR ', ') AS nama_roles,
                       GROUP_CONCAT(r.kode_role SEPARATOR ',') AS kode_roles
                FROM users u
                LEFT JOIN user_roles ur ON u.id_user = ur.id_user
                LEFT JOIN roles r ON ur.id_role = r.id_role
                GROUP BY u.id_user
                ORDER BY u.id_user DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT u.*, r.kode_role
                FROM users u
                LEFT JOIN user_roles ur ON u.id_user = ur.id_user
                LEFT JOIN roles r ON ur.id_role = r.id_role
                WHERE u.id_user = :id
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getRoles()
    {
        $sql = "SELECT * FROM roles ORDER BY id_role ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambah($data)
    {
        try {
            $this->conn->beginTransaction();

            $sql = "INSERT INTO users (nama, username, password, status)
                    VALUES (:nama, :username, :password, 'aktif')";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama'     => $data['nama'],
                ':username' => $data['username'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT)
            ]);

            $idUser = $this->conn->lastInsertId();

            $stmtRole = $this->conn->prepare("SELECT id_role FROM roles WHERE kode_role = :kode LIMIT 1");
            $stmtRole->execute([':kode' => $data['kode_role']]);
            $role = $stmtRole->fetch(PDO::FETCH_ASSOC);

            if (!$role) {
                throw new Exception("Role tidak ditemukan di sistem.");
            }

            $stmtUserRole = $this->conn->prepare("INSERT INTO user_roles (id_user, id_role) VALUES (:id_user, :id_role)");
            $stmtUserRole->execute([
                ':id_user' => $idUser,
                ':id_role' => $role['id_role']
            ]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function update($id, $data)
    {
        try {
            $this->conn->beginTransaction();

            if (!empty($data['password'])) {
                $sql = "UPDATE users SET nama = :nama, username = :username, password = :password WHERE id_user = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    ':nama'     => $data['nama'],
                    ':username' => $data['username'],
                    ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
                    ':id'       => $id
                ]);
            } else {
                $sql = "UPDATE users SET nama = :nama, username = :username WHERE id_user = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    ':nama'     => $data['nama'],
                    ':username' => $data['username'],
                    ':id'       => $id
                ]);
            }

            $stmtRole = $this->conn->prepare("SELECT id_role FROM roles WHERE kode_role = :kode LIMIT 1");
            $stmtRole->execute([':kode' => $data['kode_role']]);
            $role = $stmtRole->fetch(PDO::FETCH_ASSOC);

            if ($role) {
                $this->conn->prepare("DELETE FROM user_roles WHERE id_user = :id_user")->execute([':id_user' => $id]);
                $this->conn->prepare("INSERT INTO user_roles (id_user, id_role) VALUES (:id_user, :id_role)")
                           ->execute([':id_user' => $id, ':id_role' => $role['id_role']]);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function hapus($id)
    {
        $sql = "DELETE FROM users WHERE id_user = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}