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
backend
        $sql = "INSERT INTO users (nama, username, password, status) 
                VALUES (:nama, :username, :password, :status)";

        $sql = "INSERT INTO users (nama, username, password, status) VALUES (:nama, :username, :password, :status)";
main
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nama'     => $data['nama'],
            ':username' => $data['username'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
backend
            ':status'   => $data['status'] ?? 'aktif'

            ':status'   => $data['peran_aktif']
main
        ]);
    }

    public function update($id, $data)
    {
        if (!empty($data['password'])) {
backend
            $sql = "UPDATE users SET 
                        nama = :nama, 
                        username = :username, 
                        password = :password, 
                        status = :status 
                    WHERE id_user = :id";
            $stmt = $this->conn->prepare($sql);


            $sql = "UPDATE users SET nama = :nama, username = :username, password = :password, status = :status WHERE id_user = :id";
            $stmt = $this->conn->prepare($sql);
main
            return $stmt->execute([
                ':nama'     => $data['nama'],
                ':username' => $data['username'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
backend
                ':status'   => $data['status'] ?? 'aktif',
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
                ':status'   => $data['status'] ?? 'aktif',

                ':status'   => $data['peran_aktif'],
                ':id'       => $id
            ]);
        } else {
            $sql = "UPDATE users SET nama = :nama, username = :username, status = :status WHERE id_user = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':nama'     => $data['nama'],
                ':username' => $data['username'],
                ':status'   => $data['peran_aktif'],
main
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