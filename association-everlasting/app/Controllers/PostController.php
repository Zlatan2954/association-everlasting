<?php
namespace App\Controllers;

use App\Models\Post;
use App\Utils\ImageHandler;
use App\Utils\Text; // Pour générer le slug

class PostController {
    
    public function store() {
        // 1. Upload de l'image
        $imageResult = ImageHandler::upload($_FILES['featured_image']);
        $filename = $imageResult['success'] ? $imageResult['filename'] : 'default.jpg';

        // 2. Préparation des données
        $data = [
            'user_id'     => $_SESSION['user_id'],
            'category_id' => $_POST['category_id'],
            'title'       => htmlspecialchars($_POST['title']),
            'slug'        => $this->slugify($_POST['title']),
            'content'     => $_POST['content'], // On pourrait utiliser un parser Markdown ou HTML Purifier
            'image'       => $filename,
            'status'      => 'published'
        ];

        // 3. Insertion
        $postModel = new Post();
        if ($postModel->create($data)) {
            header('Location: /admin/posts?success=1');
        } else {
            die("Erreur lors de la création de l'article.");
        }
    }

    private function slugify($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        return strtolower($text);
    }
}