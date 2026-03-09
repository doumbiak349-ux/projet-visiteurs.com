<?php
require_once __DIR__ . '/../config/database.php';

class VisitorSystem {
    private $conn;
    private $db;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    // Gestion des utilisateurs
    public function login($username, $password) {
        try {
            $query = "SELECT * FROM users WHERE username = :username";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            if ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if (password_verify($password, $user['password'])) {
                    return $user;
                }
            }
            return false;
        } catch(PDOException $e) {
            error_log("Erreur login: " . $e->getMessage());
            return false;
        }
    }

    public function createUser($username, $password, $role = 'user') {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':role', $role);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Erreur createUser: " . $e->getMessage());
            return false;
        }
    }

    public function getAllUsers() {
        try {
            $query = "SELECT id, username, role, created_at FROM users ORDER BY username";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Erreur getAllUsers: " . $e->getMessage());
            return [];
        }
    }

    public function deleteUser($id) {
        try {
            $query = "DELETE FROM users WHERE id = :id AND username != 'admin'";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Erreur deleteUser: " . $e->getMessage());
            return false;
        }
    }

    public function changePassword($id, $newPassword) {
        try {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $query = "UPDATE users SET password = :password WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Erreur changePassword: " . $e->getMessage());
            return false;
        }
    }

    // Gestion des visiteurs
    public function addVisitor($data) {
        try {
            $query = "INSERT INTO visitors (nom, telephone, email, piece_identite, date_visite, enregistre_par) 
                      VALUES (:nom, :telephone, :email, :piece, :date_visite, :enregistre_par)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nom', $data['nom']);
            $stmt->bindParam(':telephone', $data['telephone']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':piece', $data['piece']);
            $stmt->bindParam(':date_visite', $data['date']);
            $stmt->bindParam(':enregistre_par', $data['enregistrePar']);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Erreur addVisitor: " . $e->getMessage());
            return false;
        }
    }

    // ✅ MÉTHODE CORRIGÉE : getTodayVisitors()
    public function getTodayVisitors($userId = null) {
        try {
            $today = date('Y-m-d');
            
            if ($userId) {
                // Pour un utilisateur spécifique
                $query = "SELECT v.*, u.username as enregistreur FROM visitors v 
                          LEFT JOIN users u ON v.enregistre_par = u.id 
                          WHERE v.date_visite = :today AND v.enregistre_par = :user_id 
                          ORDER BY v.created_at DESC";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':user_id', $userId);
            } else {
                // Pour l'admin (tous les visiteurs)
                $query = "SELECT v.*, u.username as enregistreur FROM visitors v 
                          LEFT JOIN users u ON v.enregistre_par = u.id 
                          WHERE v.date_visite = :today 
                          ORDER BY v.created_at DESC";
                $stmt = $this->conn->prepare($query);
            }
            
            $stmt->bindParam(':today', $today);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch(PDOException $e) {
            error_log("Erreur getTodayVisitors: " . $e->getMessage());
            return [];
        }
    }

    // ✅ NOUVELLE MÉTHODE : getVisitorCount()
    public function getVisitorCount() {
        try {
            $today = date('Y-m-d');
            $query = "SELECT COUNT(*) as count FROM visitors WHERE date_visite = :today";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':today', $today);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'];
        } catch(PDOException $e) {
            error_log("Erreur getVisitorCount: " . $e->getMessage());
            return 0;
        }
    }

    public function updateVisitor($id, $data) {
        try {
            $query = "UPDATE visitors SET nom = :nom, telephone = :telephone, email = :email, 
                      piece_identite = :piece, date_visite = :date_visite 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':nom', $data['nom']);
            $stmt->bindParam(':telephone', $data['telephone']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':piece', $data['piece']);
            $stmt->bindParam(':date_visite', $data['date']);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Erreur updateVisitor: " . $e->getMessage());
            return false;
        }
    }

    public function deleteVisitor($id) {
        try {
            $query = "DELETE FROM visitors WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Erreur deleteVisitor: " . $e->getMessage());
            return false;
        }
    }

    public function getVisitorById($id) {
        try {
            $query = "SELECT v.*, u.username as enregistreur FROM visitors v 
                      LEFT JOIN users u ON v.enregistre_par = u.id 
                      WHERE v.id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Erreur getVisitorById: " . $e->getMessage());
            return null;
        }
    }

    public function getVisitorsByDate($date, $userId = null) {
        try {
            if ($userId) {
                $query = "SELECT v.*, u.username as enregistreur FROM visitors v 
                          LEFT JOIN users u ON v.enregistre_par = u.id 
                          WHERE v.date_visite = :date AND v.enregistre_par = :user_id 
                          ORDER BY v.created_at DESC";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':user_id', $userId);
            } else {
                $query = "SELECT v.*, u.username as enregistreur FROM visitors v 
                          LEFT JOIN users u ON v.enregistre_par = u.id 
                          WHERE v.date_visite = :date 
                          ORDER BY v.created_at DESC";
                $stmt = $this->conn->prepare($query);
            }
            
            $stmt->bindParam(':date', $date);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Erreur getVisitorsByDate: " . $e->getMessage());
            return [];
        }
    }
}
?>