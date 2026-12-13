<?php

require_once __DIR__ . '/../config/Database.php';

class WaliMurid
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

backend
    // Mengambil semua data wali murid beserta nama anak (siswa) yang diasuh

auth

    // Mengambil semua data wali murid beserta nama anak (siswa) yang diasuh
main
main
    public function getAll()
    {
        $sql = "SELECT wali_murid.*, GROUP_CONCAT(siswa.nama_siswa SEPARATOR ', ') AS daftar_anak 
                FROM wali_murid 
                LEFT JOIN siswa ON wali_murid.id_wali = siswa.id_wali 
                GROUP BY wali_murid.id_wali 
                ORDER BY wali_murid.id_wali DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM wali_murid WHERE id_wali = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($data)
    {
        $sql = "INSERT INTO wali_murid (nama_wali, no_telepon, alamat)
                VALUES (:nama, :telepon, :alamat)";
        
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nama'    => $data['nama_wali'],
            ':telepon' => $data['no_telepon'],
            ':alamat'  => $data['alamat']
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE wali_murid SET
                    nama_wali = :nama,
                    no_telepon = :telepon,
                    alamat = :alamat
                WHERE id_wali = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nama'    => $data['nama_wali'],
            ':telepon' => $data['no_telepon'],
            ':alamat'  => $data['alamat'],
            ':id'      => $id
        ]);
    }

    public function hapus($id)
    {
        $sql = "DELETE FROM wali_murid WHERE id_wali = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}