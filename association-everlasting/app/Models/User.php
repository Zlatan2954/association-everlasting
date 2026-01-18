<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class User {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    // Méthode utilitaire pour créer le premier admin (à utiliser une seule fois)
    public function create($firstName, $lastName, $email, $password, $role = 'volunteer') {
        $hash = password_hash($password, PASSWORD_BCRYPT); // HASHAGE OBLIGATOIRE
        
        $stmt = $this->pdo->prepare("
            INSERT INTO users (first_name, last_name, email, password, role) 
            VALUES (:fname, :lname, :email, :pass, :role)
        ");
        
        return $stmt->execute([
            'fname' => $firstName,
            'lname' => $lastName,
            'email' => $email,
            'pass'  => $hash,
            'role'  => $role
        ]);
    }
}