<?php
namespace App\Controllers;

use App\Core\Database;

class PublicController {
    
    // Traitement du don
    public function processDonation() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO donations (donor_name, donor_email, amount, payment_status) VALUES (?, ?, ?, 'completed')");
        
        $success = $stmt->execute([
            htmlspecialchars($_POST['donor_name']),
            htmlspecialchars($_POST['donor_email']),
            $_POST['amount']
        ]);

        if ($success) {
            header('Location: /thanks?type=donation');
        }
    }

    // Inscription volontaire
    public function registerVolunteer() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO volunteers (full_name, email, phone, skills, availability, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        
        $success = $stmt->execute([
            htmlspecialchars($_POST['full_name']),
            htmlspecialchars($_POST['email']),
            htmlspecialchars($_POST['phone']),
            htmlspecialchars($_POST['skills']),
            htmlspecialchars($_POST['availability'])
        ]);

        if ($success) {
            header('Location: /thanks?type=volunteer');
        }
    }
}