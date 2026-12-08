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

auth

    // Mengambil semua data kelas beserta nama wali kelasnya
main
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

auth

    // Mengambil data kelas berdasarkan ID
main
    public function getById($id)
    {
        $sql = "SELECT * FROM kelas WHERE id_kelas = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

auth

    // Mengambil daftar guru untuk pilihan wali kelas di form
main
    public function getGuru()
    {
        $sql = "SELECT * FROM guru ORDER BY nama_guru ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

auth
  
    // Menambahkan kelas baru
main
    public function tambah($data)
    {
        $sql = "INSERT INTO kelas (nama_kelas, id_guru) VALUES (:nama_kelas, :id_guru)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nama_kelas' => $data['nama_kelas'],
            ':id_guru'    => $data['id_guru']
        ]);
    }

auth

    // Mengubah data kelas
main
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

auth

    // Menghapus data kelas
main
    public function hapus($id)
    {
        $sql = "DELETE FROM kelas WHERE id_kelas = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}