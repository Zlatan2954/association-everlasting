<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Donation {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Calcule les statistiques globales des dons pour la page d'accueil
     */
    public function getStats() {
        $sql = "SELECT 
                    SUM(amount) as total_collected, 
                    COUNT(id) as count_donations 
                FROM donations 
                WHERE payment_status = 'completed'";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère tous les dons pour l'administration
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM donations ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}