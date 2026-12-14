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
        $sql = "SELECT * FROM users ORDER BY nama ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM users WHERE id_user = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($data)
    {
        $sql = "INSERT INTO users (nama, username, password, status)
                VALUES (:nama, :username, :password, :status)";
        $stmt = $this->conn->prepare($sql);
        $status = $data['status'] ?? $data['peran_aktif'] ?? 'aktif';

        return $stmt->execute([
            ':nama'     => $data['nama'],
            ':username' => $data['username'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':status'   => $status
        ]);
    }

    public function update($id, $data)
    {
        $status = $data['status'] ?? $data['peran_aktif'] ?? 'aktif';

        if (!empty($data['password'])) {
            $sql = "UPDATE users SET
                        nama = :nama,
                        username = :username,
                        password = :password,
                        status = :status
                    WHERE id_user = :id";
            $stmt = $this->conn->prepare($sql);

            return $stmt->execute([
                ':nama'     => $data['nama'],
                ':username' => $data['username'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
                ':status'   => $status,
                ':id'       => $id
            ]);
        } else {
            $sql = "UPDATE users SET
                        nama = :nama,
                        username = :username,
                        status = :status
                    WHERE id_user = :id";
            $stmt = $this->conn->prepare($sql);

            return $stmt->execute([
                ':nama'     => $data['nama'],
                ':username' => $data['username'],
                ':status'   => $status,
                ':id'       => $id
            ]);
        }
    }

    public function hapus($id)
    {
        $sql = "DELETE FROM users WHERE id_user = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}