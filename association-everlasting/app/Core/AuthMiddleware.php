<?php
namespace App\Core;

class AuthMiddleware {
    public static function isAuthenticated() {
        // Vérifie si la session contient un ID user
        if (!isset($_SESSION['user_id'])) {
            header('Location: /admin/login');
            exit();
        }
    }

    public static function isAdmin() {
        self::isAuthenticated(); // D'abord, être connecté
        
        // Ensuite, vérifier le rôle (stocké en session pour éviter une requête SQL à chaque page)
        if ($_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            die("ACCÈS INTERDIT : Vous n'avez pas les droits d'administrateur.");
        }
    }
}