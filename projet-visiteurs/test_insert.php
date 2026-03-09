<?php
require_once 'includes/functions.php';

$system = new VisitorSystem();

// Test de création d'utilisateur
$result = $system->createUser('testuser', 'test123', 'user');
echo "Création utilisateur test : " . ($result ? "✅ Réussi" : "❌ Échoué") . "<br>";

// Test de connexion
$user = $system->login('admin', 'password');
echo "Connexion admin : " . ($user ? "✅ Réussi - " . print_r($user, true) : "❌ Échoué") . "<br>";

// Test d'ajout de visiteur
$testData = [
    'nom' => 'Test User',
    'telephone' => '0123456789',
    'email' => 'test@test.com',
    'piece' => 'ID123456',
    'date' => date('Y-m-d'),
    'enregistrePar' => 1
];
$result = $system->addVisitor($testData);
echo "Ajout visiteur : " . ($result ? "✅ Réussi" : "❌ Échoué") . "<br>";
?>