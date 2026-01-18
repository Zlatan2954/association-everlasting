<?php
// Script à lancer UNE FOIS via le navigateur : http://localhost/seed_admin.php
require 'app/Core/Database.php';
require 'app/Models/User.php';

use App\Models\User;

$userModel = new User();
// Modifie ces infos selon tes besoins
$result = $userModel->create(
    'Jean', 
    'Admin', 
    'admin@everlasting.org', 
    'MonMotDePasseSuperSecurise123!', 
    'admin'
);

if ($result) {
    echo "Admin créé avec succès ! Supprimez ce fichier maintenant. - seed_admin.php:19";
} else {
    echo "Erreur lors de la création. - seed_admin.php:21";
}