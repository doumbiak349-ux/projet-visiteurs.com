<?php
class Database {
    private $host = "localhost";
    private $db_name = "visiteurs_system";
    private $username = "root";
    private $password = ""; // Pour XAMPP c'est vide, pour MAMP c'est "root"
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8", 
                $this->username, 
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $this->conn;
        } catch(PDOException $e) {
            die("Erreur de connexion: " . $e->getMessage());
        }
    }
}
?>