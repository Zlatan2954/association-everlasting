# Association Everlasting Impact - Prototype MVC

Ce projet est une application PHP native utilisant une architecture MVC (Modèle-Vue-Contrôleur).
Il s'agit actuellement d'un **prototype fonctionnel (Mockup)**.

## ⚠️ TRÈS IMPORTANT (À lire avant de toucher au code)

1.  **Persistance des données :**
    Actuellement, **IL N'Y A PAS DE BASE DE DONNÉES (MySQL/PostgreSQL)**.
    Toutes les données (Articles, Commentaires, Likes, Sessions Admin) sont stockées dans `$_SESSION` PHP.
    *Conséquence :* Si le navigateur est fermé ou la session expire, le site revient à son état initial (reset).

2.  **Uploads :**
    Le formulaire d'upload d'image simule le processus mais ne déplace pas physiquement les fichiers. Il utilise des URLs d'images par défaut ou des placeholders.

3.  **Authentification :**
    Les identifiants sont codés en dur dans `AuthController.php`.
    * User: `admin@everlasting.org`
    * Pass: `admin123`

---

## 🛠 Prérequis Serveur

* PHP 7.4 ou supérieur.
* Extension PHP `session` activée.
* Serveur Apache avec `mod_rewrite` activé (pour le routage).

## 🚀 Installation & Lancement

1.  **Cloner/Copier** les fichiers dans le dossier web (ex: `htdocs/association-everlasting`).
2.  **Document Root :**
    Le point d'entrée est le dossier `/public`.
    L'URL d'accès doit ressembler à : `http://localhost/association-everlasting/public/`

3.  **Configuration du Routeur :**
    Le routeur se trouve dans `public/index.php`.
    Si vous changez le nom du dossier racine, vous devez mettre à jour la variable `$projectPath` dans ce fichier :
    ```php
    $projectPath = '/nouveau-nom-dossier/public/index.php';
    ```

## 📂 Structure du projet

/app /Controllers # Logique métier (Admin, Blog, Auth) /public /assets # CSS, JS, Images index.php # Point d'entrée unique (Routeur) /views /admin # Vues du Back-office about.php, home.php... # Vues Front-office

## 📝 Tâches restantes pour la mise en production (To-Do)

Pour transformer ce prototype en site final, le développeur Back-End doit :

1.  [ ] Connecter une base de données (MySQL).
2.  [ ] Remplacer les tableaux `$_SESSION` dans les contrôleurs par des requêtes SQL (`PDO`).
3.  [ ] Implémenter un vrai système de login (table `users` avec `password_hash`).
4.  [ ] Gérer l'upload réel des fichiers (move_uploaded_file) vers `/public/uploads`.
5.  [ ] Sécuriser les formulaires (CSRF Token).

---
*Développé pour Association Everlasting Impact - Version Prototype v1.0*