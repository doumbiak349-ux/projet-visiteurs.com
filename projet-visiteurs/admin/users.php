<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';

SessionManager::requireAdmin();

$system = new VisitorSystem();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Retourner la liste des utilisateurs
    $users = $system->getAllUsers();
    echo json_encode($users);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'create':
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'user';
            
            if ($system->createUser($username, $password, $role)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la création']);
            }
            break;
            
        case 'changePassword':
            $userId = $_POST['user_id'] ?? 0;
            $password = $_POST['password'] ?? '';
            
            if ($system->changePassword($userId, $password)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors du changement']);
            }
            break;
            
        case 'delete':
            $userId = $_POST['user_id'] ?? 0;
            
            if ($system->deleteUser($userId)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
            }
            break;
    }
}
?>