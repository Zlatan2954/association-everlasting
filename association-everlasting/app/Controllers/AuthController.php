<?php
namespace App\Controllers;

use App\Models\User; // On aura besoin du modèle User

class AuthController {
    public function login() {
        $viewPath = dirname(__DIR__, 2) . '/views/admin/login.php';
        $error = null;

        // Si le formulaire est envoyé
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            // Simulation de connexion (à remplacer par ton modèle User plus tard)
            // Dans app/Controllers/AuthController.php, dans la fonction login() :

            if ($email === 'admin@everlasting.org' && $password === 'admin123') {
                $_SESSION['admin_logged_in'] = true;
    
                // On utilise le chemin complet pour être sûr qu'Apache ne se perde pas
                header('Location: /association-everlasting/public/index.php/admin/dashboard');
                exit();
            }
        }

        require_once $viewPath;
    }
}