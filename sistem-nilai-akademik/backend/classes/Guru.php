<?php

require_once __DIR__ . '/../config/Database.php';

class Guru
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

backend
    // Mengambil semua data guru

auth

    // Mengambil semua data guru
main
main
    public function getAll()
    {
        $sql = "SELECT * FROM guru ORDER BY id_guru DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

backend
    // Mengambil satu data guru berdasarkan ID

auth

    // Mengambil satu data guru berdasarkan ID
main
main
    public function getById($id)
    {
        $sql = "SELECT * FROM guru WHERE id_guru = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

backend
    // Menambahkan data guru baru

auth

    // Menambahkan data guru baru
main
main
    public function tambah($data)
    {
        $sql = "INSERT INTO guru (nip, nama_guru, jenis_kelamin, no_telepon, alamat)
                VALUES (:nip, :nama, :jk, :telepon, :alamat)";
        
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nip'     => $data['nip'],
            ':nama'    => $data['nama_guru'],
            ':jk'      => $data['jenis_kelamin'],
            ':telepon' => $data['no_telepon'],
            ':alamat'  => $data['alamat']
        ]);
    }

backend
    // Mengubah data guru

auth

    // Mengubah data guru
main
main
    public function update($id, $data)
    {
        $sql = "UPDATE guru SET
                    nip = :nip,
                    nama_guru = :nama,
                    jenis_kelamin = :jk,
                    no_telepon = :telepon,
                    alamat = :alamat
                WHERE id_guru = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nip'     => $data['nip'],
            ':nama'    => $data['nama_guru'],
            ':jk'      => $data['jenis_kelamin'],
            ':telepon' => $data['no_telepon'],
            ':alamat'  => $data['alamat'],
            ':id'      => $id
        ]);
    }

backend
    // Menghapus data guru

auth

    // Menghapus data guru
main
main
    public function hapus($id)
    {
        $sql = "DELETE FROM guru WHERE id_guru = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}