<?php
namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Models\Volunteer;

class VolunteerController {

    public function __construct() {
        AuthMiddleware::isAdmin();
    }

    public function index() {
        $model = new Volunteer();
        $volunteers = $model->getAll();
        
        $pageTitle = "Candidatures Volontaires";
        require __DIR__ . '/../../views/admin/volunteers/index.php';
    }

    public function updateStatus() {
        $id = $_GET['id'] ?? null;
        $status = $_GET['status'] ?? null;

        if ($id && $status) {
            $model = new Volunteer();
            $model->updateStatus($id, $status);
        }
        header('Location: /admin/volunteers?updated=1');
        exit();
    }
}