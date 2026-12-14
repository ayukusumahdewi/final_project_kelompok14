<?php

class Database
{
    private $host = "127.0.0.1";
    private $port = "3306";
    private $db_name = "db_sistem_nilai";
    private $username = "root";
 fitur_admin
 HEAD

backend
 main
    private $password = "Aku00"; // Default Laragon kosong "". Kalau MySQL lu diset password, ganti jadi "Aku00"
    private $conn = null;

    public function getConnection()
    {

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

        }
    }
}
<?php

class Database
{
    private string $host = 'localhost';
    private string $dbName = 'schoolcare'; // Sesuaikan dengan nama database Anda
    private string $username = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';
    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
main
        if ($this->conn !== null) {
            return $this->conn;
        }

backend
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

 fitur_admin_mata_pelajaran
        }

        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Koneksi database gagal. Silakan periksa konfigurasi server.");
        }

        return $this->conn;
main
    }
}