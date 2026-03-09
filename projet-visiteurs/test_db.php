<?php
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "✅ Connexion à la base de données réussie !<br>";
        
        // Vérifier si les tables existent
        $tables = $db->query("SHOW TABLES");
        echo "Tables dans la base de données :<br>";
        while($table = $tables->fetch()) {
            echo "- " . $table[0] . "<br>";
        }
    } else {
        echo "❌ Échec de la connexion";
    }
} catch(PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>