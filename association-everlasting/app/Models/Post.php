<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Post {
    private $db;

    public function __construct() {
        // Récupère l'instance de connexion à la base de données
        $this->db = Database::getInstance();
    }

    /**
     * Récupère les derniers articles avec les détails de catégorie
     */
    public function getLatest($limit = 3) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'published'
                ORDER BY p.created_at DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un article spécifique par son slug
     */
    public function getBySlug($slug) {
        $sql = "SELECT p.*, c.name as category_name, u.first_name, u.last_name
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN users u ON p.user_id = u.id
                WHERE p.slug = :slug";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}