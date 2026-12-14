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
 fitur_admin
 HEAD
        $sql = "INSERT INTO users (nama, username, password, status) 
                VALUES (:nama, :username, :password, :status)";

        $sql = "INSERT INTO users (nama, username, password, status) VALUES (:nama, :username, :password, :status)";
 fitur_admin_mata_pelajaran

backend
        $sql = "INSERT INTO users (nama, username, password, status) 
                VALUES (:nama, :username, :password, :status)";

        $sql = "INSERT INTO users (nama, username, password, status) VALUES (:nama, :username, :password, :status)";
main
 main
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nama'     => $data['nama'],
            ':username' => $data['username'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
 fitur_admin
 HEAD
            ':status'   => $data['status'] ?? 'aktif'

            ':status'   => $data['peran_aktif']
 fitur_admin_mata_pelajaran

backend
            ':status'   => $data['status'] ?? 'aktif'

            ':status'   => $data['peran_aktif']
main
 main
        ]);
    }

    public function update($id, $data)
    {
        if (!empty($data['password'])) {
 fitur_admin
 HEAD

backend
 main
            $sql = "UPDATE users SET 
                        nama = :nama, 
                        username = :username, 
                        password = :password, 
                        status = :status 
                    WHERE id_user = :id";
            $stmt = $this->conn->prepare($sql);

 fitur_admin

            $sql = "UPDATE users SET nama = :nama, username = :username, password = :password, status = :status WHERE id_user = :id";
            $stmt = $this->conn->prepare($sql);
 fitur_admin_mata_pelajaran


            $sql = "UPDATE users SET nama = :nama, username = :username, password = :password, status = :status WHERE id_user = :id";
            $stmt = $this->conn->prepare($sql);
main
 main
            return $stmt->execute([
                ':nama'     => $data['nama'],
                ':username' => $data['username'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
 fitur_admin
 HEAD

backend
 main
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
 fitur_admin



 main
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
 fitur_admin
 fitur_admin_mata_pelajaran

main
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