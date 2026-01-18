<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Volunteer {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM volunteers ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $allowedStatus = ['pending', 'contacted', 'approved', 'rejected'];
        if (!in_array($status, $allowedStatus)) return false;

        $stmt = $this->pdo->prepare("UPDATE volunteers SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM volunteers WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}