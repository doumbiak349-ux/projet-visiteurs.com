<?php
// Activer l'affichage des erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/session.php';
require_once 'includes/functions.php';

// Vérifier si l'utilisateur est connecté
SessionManager::requireLogin();

// Initialiser le système
$system = new VisitorSystem();

// ✅ CORRECTION LIGNE 7: Déterminer l'ID utilisateur pour les requêtes
$userId = null;
if (!SessionManager::isAdmin()) {
    $userId = $_SESSION['user_id']; // Pour les utilisateurs normaux, on filtre par leur ID
}

// Récupérer les visiteurs du jour avec le bon paramètre
$todayVisitors = $system->getTodayVisitors($userId);

// Récupérer le compteur total des visiteurs du jour
$visitorCount = $system->getVisitorCount();

// Récupérer la date du jour
$today = date('Y-m-d');
$todayDisplay = date('d/m/Y');

// Message de notification
$message = '';
$messageType = '';

// Traitement des formulaires
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Déconnexion
    if (isset($_POST['logout'])) {
        SessionManager::logout();
    }
    
    // Ajout d'un visiteur
    if (isset($_POST['add_visitor'])) {
        $data = [
            'nom' => $_POST['nom'] ?? '',
            'telephone' => $_POST['telephone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'piece' => $_POST['piece'] ?? '',
            'date' => $_POST['date'] ?? date('Y-m-d'),
            'enregistrePar' => $_SESSION['user_id']
        ];
        
        // Validation
        if (!empty($data['nom']) && !empty($data['telephone']) && !empty($data['email'])) {
            if ($system->addVisitor($data)) {
                $message = "Visiteur enregistré avec succès !";
                $messageType = "success";
                // Recharger la liste après ajout
                $todayVisitors = $system->getTodayVisitors($userId);
                $visitorCount = $system->getVisitorCount();
            } else {
                $message = "Erreur lors de l'enregistrement.";
                $messageType = "error";
            }
        } else {
            $message = "Veuillez remplir tous les champs.";
            $messageType = "error";
        }
    }
    
    // Suppression d'un visiteur
    if (isset($_POST['delete_visitor'])) {
        $id = $_POST['visitor_id'] ?? 0;
        if ($id > 0 && $system->deleteVisitor($id)) {
            $message = "Visiteur supprimé !";
            $messageType = "success";
            // Recharger la liste après suppression
            $todayVisitors = $system->getTodayVisitors($userId);
            $visitorCount = $system->getVisitorCount();
        }
    }
}

// Récupérer la liste des utilisateurs si admin
$users = [];
if (SessionManager::isAdmin()) {
    $users = $system->getAllUsers();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Système Visiteurs</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .admin-bg {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .user-bg {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        h2 {
            color: #333;
            font-size: 28px;
        }

        .user-info {
            background: white;
            padding: 10px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info span {
            font-weight: bold;
            color: #667eea;
        }

        .logout-btn {
            background: #f5576c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #f093fb;
        }

        .message {
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
            animation: slideIn 0.3s;
        }

        .message.success {
            background: #84fab0;
            color: #155724;
        }

        .message.error {
            background: #f5576c;
            color: #721c24;
        }

        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h4 {
            color: #666;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
        }

        .section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
        }

        input:focus, select:focus {
            border-color: #667eea;
            outline: none;
        }

        button {
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .table-responsive {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px;
            font-weight: 600;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            text-align: center;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .edit-btn {
            background: #f6d365;
            padding: 5px 10px;
            font-size: 12px;
        }

        .delete-btn {
            background: #f5576c;
            padding: 5px 10px;
            font-size: 12px;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge.admin {
            background: #667eea;
            color: white;
        }

        .badge.user {
            background: #84fab0;
            color: #333;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            .header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .user-info {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container <?php echo SessionManager::isAdmin() ? 'admin-bg' : 'user-bg'; ?>">
        
        <!-- Header avec infos utilisateur -->
        <div class="header">
            <h2>
                <?php echo SessionManager::isAdmin() ? '👑 Administration' : '👤 Mon Espace'; ?>
            </h2>
            <div class="user-info">
                <div>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    (<?php echo SessionManager::isAdmin() ? 'Admin' : 'Utilisateur'; ?>)
                </div>
                <form method="POST">
                    <button type="submit" name="logout" class="logout-btn">Déconnexion</button>
                </form>
            </div>
        </div>

        <!-- Messages de notification -->
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>📅 Visiteurs aujourd'hui</h4>
                <div class="stat-number"><?php echo $visitorCount; ?></div>
                <small><?php echo $todayDisplay; ?></small>
            </div>
            <div class="stat-card">
                <h4>📝 Mes enregistrements</h4>
                <div class="stat-number">
                    <?php 
                    if (!SessionManager::isAdmin()) {
                        $myVisitors = array_filter($todayVisitors, function($v) {
                            return $v['enregistre_par'] == $_SESSION['user_id'];
                        });
                        echo count($myVisitors);
                    } else {
                        echo count($todayVisitors);
                    }
                    ?>
                </div>
                <small>Aujourd'hui</small>
            </div>
            <?php if (SessionManager::isAdmin()): ?>
            <div class="stat-card">
                <h4>👥 Utilisateurs</h4>
                <div class="stat-number"><?php echo count($users); ?></div>
                <small>Total</small>
            </div>
            <?php endif; ?>
        </div>

        <?php if (SessionManager::isAdmin()): ?>
        <!-- Section Admin - Gestion utilisateurs -->
        <div class="section">
            <h3>👥 Gestion des utilisateurs</h3>
            
            <div class="form-grid">
                <input type="text" id="newUsername" placeholder="Nom d'utilisateur">
                <input type="password" id="newPassword" placeholder="Mot de passe">
                <select id="newRole">
                    <option value="user">Utilisateur</option>
                    <option value="admin">Administrateur</option>
                </select>
                <button onclick="createUser()">➕ Créer utilisateur</button>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Rôle</th>
                            <th>Date création</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td>
                                <span class="badge <?php echo $user['role']; ?>">
                                    <?php echo $user['role'] === 'admin' ? '👑 Admin' : '👤 User'; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                            <td class="action-buttons">
                                <button class="edit-btn" onclick="changePassword(<?php echo $user['id']; ?>)">
                                    🔑 Mot de passe
                                </button>
                                <?php if ($user['username'] !== 'admin'): ?>
                                <button class="delete-btn" onclick="deleteUser(<?php echo $user['id']; ?>)">
                                    🗑️ Supprimer
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
        
        <!-- Section Utilisateur - Ajout visiteur -->
        <div class="section">
            <h3>📝 Enregistrer un visiteur</h3>
            
            <form method="POST">
                <div class="form-grid">
                    <input type="text" name="nom" placeholder="Nom complet" required>
                    <input type="tel" name="telephone" placeholder="Téléphone" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="text" name="piece" placeholder="N° pièce identité" required>
                    <input type="date" name="date" value="<?php echo $today; ?>" required>
                </div>
                <button type="submit" name="add_visitor">💾 Enregistrer</button>
            </form>
        </div>
        <?php endif; ?>

        <!-- Section visiteurs du jour -->
        <div class="section">
            <h3>📋 Visiteurs du <?php echo $todayDisplay; ?></h3>
            
            <div class="form-grid" style="grid-template-columns: 1fr auto;">
                <input type="text" id="searchInput" placeholder="🔍 Rechercher..." onkeyup="filterTable()">
                <button onclick="exportToCSV()">📥 Exporter CSV</button>
            </div>

            <div class="table-responsive">
                <table id="visitorsTable">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Téléphone</th>
                            <th>Email</th>
                            <th>N° Pièce</th>
                            <th>Heure</th>
                            <th>Enregistré par</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($todayVisitors)): ?>
                            <tr>
                                <td colspan="7" class="no-data">
                                    Aucun visiteur enregistré aujourd'hui
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($todayVisitors as $visitor): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($visitor['nom']); ?></td>
                                <td><?php echo htmlspecialchars($visitor['telephone']); ?></td>
                                <td><?php echo htmlspecialchars($visitor['email']); ?></td>
                                <td><?php echo htmlspecialchars($visitor['piece_identite']); ?></td>
                                <td><?php echo date('H:i', strtotime($visitor['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($visitor['enregistreur'] ?? 'N/A'); ?></td>
                                <td class="action-buttons">
                                    <?php if (!SessionManager::isAdmin() && $visitor['enregistre_par'] == $_SESSION['user_id']): ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer ?')">
                                            <input type="hidden" name="visitor_id" value="<?php echo $visitor['id']; ?>">
                                            <button type="submit" name="delete_visitor" class="delete-btn">
                                                🗑️ Supprimer
                                            </button>
                                        </form>
                                    <?php elseif (SessionManager::isAdmin()): ?>
                                        <span class="badge admin">Admin</span>
                                    <?php else: ?>
                                        <span class="badge user">Lecture seule</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Fonction de recherche dans le tableau
        function filterTable() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            let rows = document.querySelectorAll('#visitorsTable tbody tr');
            
            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(input) ? '' : 'none';
            });
        }

        // Fonction pour exporter en CSV
        function exportToCSV() {
            let rows = document.querySelectorAll('#visitorsTable tr');
            let csv = [];
            
            rows.forEach(row => {
                let rowData = [];
                row.querySelectorAll('td:not(:last-child)').forEach(cell => {
                    rowData.push('"' + cell.textContent.replace(/"/g, '""') + '"');
                });
                if (rowData.length > 0) {
                    csv.push(rowData.join(','));
                }
            });
            
            if (csv.length > 0) {
                let blob = new Blob([csv.join('\n')], { type: 'text/csv' });
                let link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'visiteurs_<?php echo $today; ?>.csv';
                link.click();
            }
        }

        // Fonctions pour l'admin
        function createUser() {
            let username = document.getElementById('newUsername').value;
            let password = document.getElementById('newPassword').value;
            let role = document.getElementById('newRole').value;

            if (!username || !password) {
                alert('Veuillez remplir tous les champs');
                return;
            }

            if (password.length < 6) {
                alert('Le mot de passe doit contenir au moins 6 caractères');
                return;
            }

            let formData = new FormData();
            formData.append('action', 'create');
            formData.append('username', username);
            formData.append('password', password);
            formData.append('role', role);

            fetch('admin/users.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Utilisateur créé avec succès');
                    location.reload();
                } else {
                    alert('❌ ' + (data.message || 'Erreur lors de la création'));
                }
            })
            .catch(error => {
                alert('❌ Erreur de connexion');
                console.error(error);
            });
        }

        function changePassword(userId) {
            let newPassword = prompt('Nouveau mot de passe (min. 6 caractères) :');
            if (!newPassword) return;
            
            if (newPassword.length < 6) {
                alert('Le mot de passe doit contenir au moins 6 caractères');
                return;
            }

            let formData = new FormData();
            formData.append('action', 'changePassword');
            formData.append('user_id', userId);
            formData.append('password', newPassword);

            fetch('admin/users.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Mot de passe modifié');
                } else {
                    alert('❌ Erreur lors du changement');
                }
            });
        }

        function deleteUser(userId) {
            if (!confirm('⚠️ Supprimer cet utilisateur ?')) return;

            let formData = new FormData();
            formData.append('action', 'delete');
            formData.append('user_id', userId);

            fetch('admin/users.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Utilisateur supprimé');
                    location.reload();
                } else {
                    alert('❌ ' + (data.message || 'Erreur lors de la suppression'));
                }
            });
        }

        // Auto-refresh toutes les 30 secondes (optionnel)
        // setInterval(() => location.reload(), 30000);
    </script>
</body>
</html>