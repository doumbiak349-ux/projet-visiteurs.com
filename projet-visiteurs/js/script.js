$(document).ready(function() {
    // Charger la liste des utilisateurs pour l'admin
    if ($('#adminSection').length) {
        loadUsers();
    }

    // Actualiser toutes les 30 secondes
    setInterval(refreshVisitorList, 30000);
});

// Fonctions admin
function loadUsers() {
    $.ajax({
        url: 'admin/users.php',
        method: 'GET',
        dataType: 'json',
        success: function(users) {
            displayUsers(users);
        },
        error: function() {
            showNotification('Erreur lors du chargement des utilisateurs', 'error');
        }
    });
}

function displayUsers(users) {
    let html = '';
    users.forEach(function(user, index) {
        html += `<tr>
            <td>${escapeHtml(user.username)}</td>
            <td>${escapeHtml(user.role)}</td>
            <td>${escapeHtml(user.created_at)}</td>
            <td>
                <button class="edit-btn" onclick="changePassword(${user.id})">Changer mot de passe</button>
                ${user.username !== 'admin' ? `<button class="delete-btn" onclick="deleteUser(${user.id})">Supprimer</button>` : ''}
            </td>
        </tr>`;
    });
    $('#userList').html(html);
}

function createUser() {
    let username = $('#newUser').val().trim();
    let password = $('#newPass').val().trim();
    let role = $('#userRole').val();

    if (!username || !password) {
        showNotification('Veuillez remplir tous les champs', 'error');
        return;
    }

    $.ajax({
        url: 'admin/users.php',
        method: 'POST',
        data: {
            action: 'create',
            username: username,
            password: password,
            role: role
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showNotification('Utilisateur créé avec succès', 'success');
                $('#newUser, #newPass').val('');
                loadUsers();
            } else {
                showNotification(response.message, 'error');
            }
        },
        error: function() {
            showNotification('Erreur lors de la création', 'error');
        }
    });
}

function changePassword(userId) {
    let newPassword = prompt('Nouveau mot de passe :');
    if (!newPassword) return;

    $.ajax({
        url: 'admin/users.php',
        method: 'POST',
        data: {
            action: 'changePassword',
            user_id: userId,
            password: newPassword
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showNotification('Mot de passe modifié avec succès', 'success');
            } else {
                showNotification(response.message, 'error');
            }
        }
    });
}

function deleteUser(userId) {
    if (!confirm('Supprimer cet utilisateur ?')) return;

    $.ajax({
        url: 'admin/users.php',
        method: 'POST',
        data: {
            action: 'delete',
            user_id: userId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showNotification('Utilisateur supprimé', 'success');
                loadUsers();
            } else {
                showNotification(response.message, 'error');
            }
        }
    });
}

// Fonctions visiteurs
function editVisitor(id) {
    // Implémenter la modification avec un modal
    let nom = prompt('Nouveau nom :');
    if (nom) {
        $.ajax({
            url: 'ajax/update_visitor.php',
            method: 'POST',
            data: {
                id: id,
                nom: nom
            },
            success: function() {
                refreshVisitorList();
                showNotification('Visiteur modifié', 'success');
            }
        });
    }
}

function deleteVisitor(id) {
    if (!confirm('Supprimer ce visiteur ?')) return;

    $.ajax({
        url: 'ajax/delete_visitor.php',
        method: 'POST',
        data: { id: id },
        success: function() {
            refreshVisitorList();
            showNotification('Visiteur supprimé', 'success');
        }
    });
}

function refreshVisitorList() {
    $.ajax({
        url: 'ajax/get_visitors.php',
        method: 'GET',
        success: function(data) {
            $('#todayVisitors').html(data);
            $('#todayCount').text($('#todayVisitors tr').length);
        }
    });
}

// Utilitaires
function showNotification(message, type) {
    let notification = $(`<div class="alert alert-${type}">${message}</div>`);
    $('#dashboard').prepend(notification);
    setTimeout(() => notification.fadeOut(), 3000);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}