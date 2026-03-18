<?php
class Database {
    private $host = "localhost";
    private $db = "playlist_db";
    private $user = "root";
    private $pass = "";
    public $conn;

    public function connect() {
        $this->conn = null;
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            die("Database connection failed: " . $e->getMessage());
        }
        return $this->conn;
    }
}
?>