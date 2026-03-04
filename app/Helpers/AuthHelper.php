<?php
namespace App\Helpers;

class AuthHelper {
    public static function checkLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URL_BASE . '/auth/login');
            exit;
        }
    }

    public static function userName() {
        return $_SESSION['user_name'] ?? 'Usuário';
    }
}