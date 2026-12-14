<?php

require_once __DIR__ . '/../config/Database.php';

class Siswa
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

backend
    // Mengambil semua data siswa

auth

    // Mengambil semua data siswa
main
main
    public function getAll()
    {
        $sql = "SELECT siswa.*, kelas.nama_kelas, wali_murid.nama_wali 
                FROM siswa 
                JOIN kelas ON siswa.id_kelas = kelas.id_kelas 
                LEFT JOIN wali_murid ON siswa.id_wali = wali_murid.id_wali 
                ORDER BY siswa.id_siswa DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

backend

auth
    public function getKelas()
    {
        $sql = "SELECT * FROM kelas ORDER BY nama_kelas ASC";

main
    // Mengambil daftar kelas
    public function getKelas()
    {
        $sql = "SELECT * FROM kelas ORDER BY nama_kelas ASC";
 fitur_admin
 HEAD


 fitur_admin_mata_pelajaran

backend


main
main
 main
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

backend

auth
    public function getById($id)
    {
        $sql = "SELECT * FROM siswa WHERE id_siswa = :id";

main
    // Mengambil satu data siswa
    public function getById($id)
    {
        $sql = "SELECT * FROM siswa WHERE id_siswa = :id";
 fitur_admin
 HEAD


 fitur_admin_mata_pelajaran

backend


main
main
 main
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

backend
    // Menambahkan data siswa baru

auth

    // Menambahkan data siswa baru
main
main
    public function tambah($data)
    {
        $sql = "INSERT INTO siswa (nis, nisn, nama_siswa, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, id_kelas, id_wali)
                VALUES (:nis, :nisn, :nama, :jk, :tempat, :tanggal, :alamat, :kelas, :wali)";
        
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nis'     => $data['nis'],
            ':nisn'    => $data['nisn'],
            ':nama'    => $data['nama_siswa'],
            ':jk'      => $data['jenis_kelamin'],
            ':tempat'  => $data['tempat_lahir'],
            ':tanggal' => $data['tanggal_lahir'] ?: null,
            ':alamat'  => $data['alamat'],
            ':kelas'   => $data['id_kelas'],
            ':wali'    => $data['id_wali']
        ]);
    }

backend
    // Mengubah data siswa

auth

    // Mengubah data siswa
main
main
    public function update($id, $data)
    {
        $sql = "UPDATE siswa SET
                    nis = :nis,
                    nisn = :nisn,
                    nama_siswa = :nama,
                    jenis_kelamin = :jk,
                    tempat_lahir = :tempat,
                    tanggal_lahir = :tanggal,
                    alamat = :alamat,
                    id_kelas = :kelas,
                    id_wali = :wali
                WHERE id_siswa = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nis'     => $data['nis'],
            ':nisn'    => $data['nisn'],
            ':nama'    => $data['nama_siswa'],
            ':jk'      => $data['jenis_kelamin'],
            ':tempat'  => $data['tempat_lahir'],
            ':tanggal' => $data['tanggal_lahir'] ?: null,
            ':alamat'  => $data['alamat'],
            ':kelas'   => $data['id_kelas'],
            ':wali'    => $data['id_wali'],
            ':id'      => $id
        ]);
    }

 fitur_admin
 HEAD


 fitur_admin_mata_pelajaran

backend

auth
    public function hapus($id)
    {
        $sql = "DELETE FROM siswa WHERE id_siswa = :id";


main
 main
    // Menghapus data siswa
    public function hapus($id)
    {
        $sql = "DELETE FROM siswa WHERE id_siswa = :id";
 fitur_admin
 HEAD


 fitur_admin_mata_pelajaran

backend


main
main
 main
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

 fitur_admin
 HEAD
    // Mengambil daftar wali murid untuk pilihan di form

    // Menambahkan method untuk mengambil daftar wali murid untuk pilihan di form
 fitur_admin_mata_pelajaran

backend
    // Mengambil daftar wali murid untuk pilihan di form

auth

    // Menambahkan method untuk mengambil daftar wali murid untuk pilihan di form
main
main
 main
    public function getWaliMurid()
    {
        $sql = "SELECT * FROM wali_murid ORDER BY nama_wali ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
 fitur_admin
 HEAD


 fitur_admin_mata_pelajaran

backend


auth


main
main
 main
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}