<?php
namespace App\Controllers;

class BlogController {
    
    // Gérer le LIKE
    public function likeArticle() {
        // On récupère l'ID de l'article depuis l'URL (ex: ?id=1)
        $id = $_GET['id'] ?? null;
        
        if ($id && isset($_SESSION['articles'])) {
            foreach ($_SESSION['articles'] as &$article) {
                if ($article['id'] == $id) {
                    $article['likes']++; // On augmente le compteur
                    
                    // On ajoute aussi une trace dans l'admin "Likes & Partages"
                    $_SESSION['interactions'][] = [
                        'user' => 'Visiteur (Client)', 
                        'action' => 'A aimé', 
                        'article' => substr($article['title'], 0, 20).'...', 
                        'date' => 'À l\'instant'
                    ];
                    break;
                }
            }
        }
        // Retour page précédente
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    // Gérer le COMMENTAIRE
    public function addComment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $articleId = $_POST['article_id'];
            $author = htmlspecialchars($_POST['author']);
            $text = htmlspecialchars($_POST['comment']);

            // Ajout dans la session
            $_SESSION['comments'][] = [
                'id' => time(),
                'article_id' => $articleId,
                'author' => $author,
                'text' => $text,
                'date' => date('d/m/Y H:i')
            ];
        }
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}