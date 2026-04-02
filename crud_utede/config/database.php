<?php
class Database {
    private $host = "localhost";
    private $db_name = "utede";
    private $username = "root";
    private $password = "";
    public $conn;

    public function conectar() {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $e) {
            die("Error conexión: " . $e->getMessage());
        }
    }
}
