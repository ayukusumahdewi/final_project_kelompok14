<?php

require_once __DIR__ . '/../config/Database.php';

class MataPelajaran
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

auth

    // Mengambil semua data mapel terurut berdasarkan tingkat dan nama
main
    public function getAll()
    {
        $sql = "SELECT * FROM mata_pelajaran ORDER BY tingkat ASC, nama_mapel ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

auth

    // Mengambil mata pelajaran berdasarkan tingkat kelas tertentu (INI YANG DICARI)
main
    public function getByTingkat($tingkat)
    {
        $sql = "SELECT * FROM mata_pelajaran WHERE tingkat = :tingkat ORDER BY nama_mapel ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':tingkat' => $tingkat]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM mata_pelajaran WHERE id_mapel = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($data)
    {
        $sql = "INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, tingkat) VALUES (:kode, :nama, :tingkat)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':kode'    => $data['kode_mapel'],
            ':nama'    => $data['nama_mapel'],
            ':tingkat' => $data['tingkat']
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE mata_pelajaran SET kode_mapel = :kode, nama_mapel = :nama, tingkat = :tingkat WHERE id_mapel = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':kode'    => $data['kode_mapel'],
            ':nama'    => $data['nama_mapel'],
            ':tingkat' => $data['tingkat'],
            ':id'      => $id
        ]);
    }

    public function hapus($id)
    {
        $sql = "DELETE FROM mata_pelajaran WHERE id_mapel = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}