<?php
namespace App\Utils;

class ImageHandler {
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    private const MAX_SIZE = 5 * 1024 * 1024; // 5 Mo

    public static function upload($file, $targetDir = 'posts') {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => "Erreur lors du transfert."];
        }

        // 1. Vérification de la taille
        if ($file['size'] > self::MAX_SIZE) {
            return ['success' => false, 'error' => "Fichier trop lourd (Max 5Mo)."];
        }

        // 2. Vérification de l'extension et du type MIME réel
        $fileInfo = pathinfo($file['name']);
        $extension = strtolower($fileInfo['extension']);
        
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($extension, self::ALLOWED_EXTENSIONS) || !str_starts_with($mimeType, 'image/')) {
            return ['success' => false, 'error' => "Format non autorisé (Uniquement JPG, PNG, WEBP)."];
        }

        // 3. Renommage unique pour éviter les collisions et l'exécution de scripts
        $newName = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = __DIR__ . '/../../public/assets/uploads/' . $targetDir . '/' . $newName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => true, 'filename' => $newName];
        }

        return ['success' => false, 'error' => "Échec du déplacement vers le dossier final."];
    }
}