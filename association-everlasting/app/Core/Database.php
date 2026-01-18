<?php
namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        // Chargement manuel du .env recommandé ici si pas de lib
        $host = 'localhost'; // À remplacer par getenv()
        $db   = 'association_everlasting_impact';
        $user = 'root';
        $pass = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Crash si erreur SQL (bien pour le dev)
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Tableaux associatifs par défaut
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Vraies requêtes préparées (Sécurité ++)
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // En prod, on log l'erreur, on n'affiche pas les détails
            die("Erreur Critique DB: Contactez l'administrateur.");
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }
}