<?php
session_start();

class SessionManager {
    public static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header("Location: index.php");
            exit();
        }
    }

    public static function requireAdmin() {
        self::requireLogin();
        if (!self::isAdmin()) {
            header("Location: index.php?error=unauthorized");
            exit();
        }
    }

    public static function logout() {
        $_SESSION = array();
        session_destroy();
        header("Location: index.php");
        exit();
    }
}
?>