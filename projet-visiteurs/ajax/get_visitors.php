<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';

SessionManager::requireLogin();

$system = new VisitorSystem();
$userId = SessionManager::isAdmin() ? null : $_SESSION['user_id'];
$visitors = $system->getTodayVisitors($userId);

foreach ($visitors as $visitor) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($visitor['nom']) . '</td>';
    echo '<td>' . htmlspecialchars($visitor['telephone']) . '</td>';
    echo '<td>' . htmlspecialchars($visitor['email']) . '</td>';
    echo '<td>' . htmlspecialchars($visitor['piece_identite']) . '</td>';
    echo '<td>' . date('H:i', strtotime($visitor['created_at'])) . '</td>';
    echo '<td>' . htmlspecialchars($visitor['enregistreur'] ?? 'N/A') . '</td>';
    echo '<td>';
    if (!SessionManager::isAdmin() && $visitor['enregistre_par'] == $_SESSION['user_id']) {
        echo '<a href="../dashboard.php?edit=' . $visitor['id'] . '" class="edit-btn">✏️</a>';
        echo '<form method="POST" action="../dashboard.php" style="display:inline;" onsubmit="return confirm(\'Supprimer?\')">';
        echo '<input type="hidden" name="visitor_id" value="' . $visitor['id'] . '">';
        echo '<button type="submit" name="delete_visitor" class="delete-btn">🗑️</button>';
        echo '</form>';
    }
    echo '</td>';
    echo '</tr>';
}
?>