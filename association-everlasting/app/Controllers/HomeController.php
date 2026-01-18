<?php
namespace App\Controllers;

use App\Models\Database; // On appelle le modèle
use PDO;

class HomeController {

    public function index() {
        // Page d'accueil : on peut aussi récupérer les 3 derniers articles ici si tu veux
        require_once dirname(__DIR__, 2) . '/views/home.php';
    }

    public function about() {
        require_once dirname(__DIR__, 2) . '/views/about.php';
    }

    public function activities() {
        // 1. Connexion à la Base de Données
        $database = new Database();
        $db = $database->getConnection();

        // 2. Récupérer les articles "Publié"
        // On utilise TRY/CATCH pour éviter l'erreur fatale si la table est vide
        try {
            $query = "SELECT * FROM articles WHERE status = 'Publié' ORDER BY created_at DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            $articles = []; // Si erreur, liste vide
        }

        // 3. Petit nettoyage pour l'affichage (Dates et Images vides)
        foreach ($articles as &$article) {
            // Formater la date
            $article['date'] = date('d/m/Y', strtotime($article['created_at']));
            
            // Image par défaut si vide
            if(empty($article['image_url'])) {
                $article['image'] = 'https://via.placeholder.com/800x400';
            } else {
                $article['image'] = $article['image_url'];
            }
            
            // Sécurité si les likes sont null
            $article['likes'] = $article['likes'] ?? 0;
        }

        require_once dirname(__DIR__, 2) . '/views/activities.php';
    }
    
    public function donation() {
        require_once dirname(__DIR__, 2) . '/views/donation.php';
    }
}