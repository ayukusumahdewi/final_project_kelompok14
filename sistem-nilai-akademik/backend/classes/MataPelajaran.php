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

    // Mengambil semua data mata pelajaran terurut berdasarkan tingkat dan nama
    public function getAll()
    {
        $sql = "SELECT * FROM mata_pelajaran ORDER BY tingkat ASC, nama_mapel ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil mata pelajaran berdasarkan tingkat kelas tertentu
    public function getByTingkat($tingkat)
    {
        $sql = "SELECT * FROM mata_pelajaran WHERE tingkat = :tingkat ORDER BY nama_mapel ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':tingkat' => $tingkat]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu data mata pelajaran berdasarkan ID
    public function getById($id)
    {
        $sql = "SELECT * FROM mata_pelajaran WHERE id_mapel = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan mata pelajaran baru
    public function tambah($data)
    {
        $sql = "INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, tingkat, kkm)
                VALUES (:kode_mapel, :nama_mapel, :tingkat, :kkm)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':kode_mapel' => $data['kode_mapel'],
            ':nama_mapel' => $data['nama_mapel'],
            ':tingkat'    => $data['tingkat'] ?? null,
            ':kkm'        => $data['kkm'] ?? null
        ]);
    }

    // Mengubah data mata pelajaran
    public function update($id, $data)
    {
        $sql = "UPDATE mata_pelajaran SET
                    kode_mapel = :kode_mapel,
                    nama_mapel = :nama_mapel,
                    tingkat = :tingkat,
                    kkm = :kkm
                WHERE id_mapel = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':kode_mapel' => $data['kode_mapel'],
            ':nama_mapel' => $data['nama_mapel'],
            ':tingkat'    => $data['tingkat'] ?? null,
            ':kkm'        => $data['kkm'] ?? null,
            ':id'         => $id
        ]);
    }

    // Menghapus data mata pelajaran
    public function hapus($id)
    {
        $sql = "DELETE FROM mata_pelajaran WHERE id_mapel = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}