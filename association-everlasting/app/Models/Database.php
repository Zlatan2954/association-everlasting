<?php
namespace App\Models;

use PDO;
use PDOException;

class Database {
    private $host = 'localhost';
    private $db_name = 'everlasting_db';
    private $username = 'root';
    private $password = ''; // Laisse vide pour XAMPP par défaut
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            die("Erreur de connexion base de données : " . $exception->getMessage());
        }
        return $this->conn;
    }
}