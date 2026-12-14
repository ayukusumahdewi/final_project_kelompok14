<?php

require_once __DIR__ . '/../config/Database.php';

class Kelas
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $sql = "SELECT kelas.*, guru.nama_guru
                FROM kelas
                LEFT JOIN guru ON kelas.id_guru = guru.id_guru
                ORDER BY kelas.nama_kelas ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kelas WHERE id_kelas = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getGuru()
    {
        $stmt = $this->conn->prepare("SELECT * FROM guru ORDER BY nama_guru ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambah($data)
    {
        $sql = "INSERT INTO kelas (nama_kelas, id_guru) VALUES (:nama_kelas, :id_guru)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nama_kelas' => $data['nama_kelas'],
            ':id_guru'    => $data['id_guru']
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE kelas SET nama_kelas = :nama_kelas, id_guru = :id_guru WHERE id_kelas = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nama_kelas' => $data['nama_kelas'],
            ':id_guru'    => $data['id_guru'],
            ':id'         => $id
        ]);
    }

    public function hapus($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kelas WHERE id_kelas = :id");
        return $stmt->execute([':id' => $id]);
    }
}