<?php

require_once __DIR__ . '/../config/Database.php';

class PeriodeAkademik
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $stmt = $this->conn->prepare("SELECT * FROM periode_akademik ORDER BY tahun_ajaran DESC, semester ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM periode_akademik WHERE id_periode = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($data)
    {
        $sql = "INSERT INTO periode_akademik (tahun_ajaran, semester, status) VALUES (:tahun, :semester, 'Tidak Aktif')";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':tahun'    => $data['tahun_ajaran'],
            ':semester' => $data['semester']
        ]);
    }

    public function setAktif($id)
    {
        $this->conn->prepare("UPDATE periode_akademik SET status = 'Tidak Aktif'")->execute();
        $stmt = $this->conn->prepare("UPDATE periode_akademik SET status = 'Aktif' WHERE id_periode = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function hapus($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM periode_akademik WHERE id_periode = :id");
        return $stmt->execute([':id' => $id]);
    }
}