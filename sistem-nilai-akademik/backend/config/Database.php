<?php

class Database
{
    private $host = "127.0.0.1";
    private $port = "3306";
    private $db_name = "db_sistem_nilai";
    private $username = "root";
<<<<<<< HEAD
    private $password = "Aku00"; // Default Laragon kosong "". Kalau MySQL lu diset password, ganti jadi "Aku00"
    private $conn = null;

    public function getConnection()
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            return $this->conn;

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
=======
    private $password = "Aku00";

    public function getConnection()
    {
        try {

            $conn = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conn;

        } catch (PDOException $e) {

            die("Koneksi database gagal: " . $e->getMessage());

>>>>>>> fitur_admin_mata_pelajaran
        }
    }
}