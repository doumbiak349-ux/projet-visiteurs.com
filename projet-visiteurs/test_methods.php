<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/functions.php';

echo "<h2>Test des méthodes de VisitorSystem</h2>";

$system = new VisitorSystem();

// Test 1: Vérifier que la classe existe
echo "<h3>1. Classe VisitorSystem</h3>";
echo "Classe chargée : " . (class_exists('VisitorSystem') ? '✅ Oui' : '❌ Non') . "<br>";

// Test 2: Vérifier les méthodes disponibles
echo "<h3>2. Méthodes disponibles</h3>";
$methods = get_class_methods($system);
foreach ($methods as $method) {
    echo "- " . $method . "<br>";
}

// Test 3: Tester getTodayVisitors
echo "<h3>3. Test getTodayVisitors()</h3>";
$visitors = $system->getTodayVisitors();
echo "Nombre de visiteurs aujourd'hui : " . count($visitors) . "<br>";

// Test 4: Tester getVisitorCount
echo "<h3>4. Test getVisitorCount()</h3>";
$count = $system->getVisitorCount();
echo "Compteur : " . $count . "<br>";

// Test 5: Connexion admin
echo "<h3>5. Test connexion admin</h3>";
$user = $system->login('admin', 'password');
if ($user) {
    echo "✅ Connexion réussie !<br>";
    echo "Bienvenue " . $user['username'] . " (" . $user['role'] . ")<br>";
} else {
    echo "❌ Échec de connexion<br>";
}
?>