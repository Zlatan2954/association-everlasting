<?php
namespace App\Controllers;

use App\Models\Database;
use PDO;

class AdminController {

    private function checkAuth() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: /association-everlasting/public/index.php/admin/login');
            exit;
        }
    }

    public function dashboard() {
        $this->checkAuth();
        require_once dirname(__DIR__, 2) . '/views/admin/dashboard.php';
    }

    public function listArticles() {
        $this->checkAuth();
        
        $database = new Database();
        $db = $database->getConnection();

        $query = "SELECT * FROM articles ORDER BY created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Formatage date
        foreach ($articles as &$article) {
            $article['date'] = date('d/m/Y', strtotime($article['created_at']));
        }

        require_once dirname(__DIR__, 2) . '/views/admin/blog_list.php';
    }

    public function createArticle() {
        $this->checkAuth();
        $message = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = htmlspecialchars($_POST['title']);
            $content = htmlspecialchars($_POST['content']);
            // Image par défaut pour l'instant (on fera l'upload réel plus tard)
            $image = 'https://via.placeholder.com/800x400'; 

            $database = new Database();
            $db = $database->getConnection();

            $query = "INSERT INTO articles (title, content, image_url, category, status, likes) VALUES (:title, :content, :image, 'Humanitaire', 'Publié', 0)";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':image', $image);

            if($stmt->execute()) {
                header('Location: /association-everlasting/public/index.php/admin/blog');
                exit;
            } else {
                $message = "Erreur SQL lors de l'enregistrement.";
            }
        }

        require_once dirname(__DIR__, 2) . '/views/admin/article_create.php';
    }
    
    // Ajoute les autres méthodes (commentaires, finances) ici si nécessaire en gardant la structure vide pour l'instant
    public function listComments() { $this->checkAuth(); require_once dirname(__DIR__, 2) . '/views/admin/comments.php'; }
    public function finances() { $this->checkAuth(); require_once dirname(__DIR__, 2) . '/views/admin/finances.php'; }
    public function listLikes() { $this->checkAuth(); require_once dirname(__DIR__, 2) . '/views/admin/likes.php'; }
}