<?php
// 1. DÉMARRAGE SESSION
session_start();

// --- INITIALISATION DES DONNÉES FICTIVES (DEMO MODE) ---
if (!isset($_SESSION['init_done'])) {
    
    // 1. Articles Fictifs (Mais interactifs !)
    $_SESSION['articles'] = [
        [
            'id' => 1,
            'title' => 'Mission Humanitaire 2025',
            'content' => 'Distribution de kits scolaires et alimentaires dans les zones rurales. Une réussite grâce à vous.',
            'image' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'category' => 'Education',
            'date' => '10/01/2026',
            'likes' => 45, // Vrai compteur
            'status' => 'Publié'
        ],
        [
            'id' => 2,
            'title' => 'Campagne de Vaccination',
            'content' => 'Notre équipe médicale est sur le terrain pour assurer la santé des plus jeunes.',
            'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'category' => 'Santé',
            'date' => '12/01/2026',
            'likes' => 128,
            'status' => 'Publié'
        ]
    ];

    // 2. Commentaires Fictifs
    $_SESSION['comments'] = [
        ['id' => 1, 'article_id' => 1, 'author' => 'Sophie Martin', 'text' => 'Bravo pour cette initiative !', 'date' => 'Hier'],
        ['id' => 2, 'article_id' => 1, 'author' => 'Marc Dubois', 'text' => 'Comment puis-je participer ?', 'date' => 'Auj.']
    ];

    // 3. Likes & Partages (Admin vue)
    $_SESSION['interactions'] = [
        ['user' => 'Jean D.', 'action' => 'A aimé', 'article' => 'Mission Humanitaire', 'date' => 'Il y a 2h'],
        ['user' => 'Alice K.', 'action' => 'A partagé', 'article' => 'Campagne Santé', 'date' => 'Il y a 5h']
    ];

    $_SESSION['init_done'] = true; // On marque que c'est fait
}

// 2. DÉFINITION DES CHEMINS
define('ROOT_PATH', dirname(__DIR__));

// 3. AUTOLOADER
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = ROOT_PATH . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require_once $file;
});

// 4. NETTOYAGE DE L'URL (CORRIGÉ POUR TOUTES LES PAGES)
$uri = $_SERVER['REQUEST_URI'];

// On enlève le chemin du dossier projet pour ne garder que la "fin" de l'URL
$projectPath = '/association-everlasting/public/index.php';
$projectPathShort = '/association-everlasting/public';

// On remplace le chemin complet par vide
$uri = str_replace($projectPath, '', $uri);
$uri = str_replace($projectPathShort, '', $uri);

// On nettoie les paramètres (?id=...) et les slashs
$uri = strtok($uri, '?');
if ($uri == '') {
    $uri = '/';
}

// 5. LE ROUTEUR (SWITCH)
switch ($uri) {
    // --- PAGES PUBLIQUES ---
    case '/':
    case '/home':
        (new App\Controllers\HomeController())->index();
        break;

    case '/about':
        (new App\Controllers\HomeController())->about();
        break;

    case '/don':
        (new App\Controllers\HomeController())->donate();
        break;
    
    case '/activites':
        (new App\Controllers\HomeController())->activities();
        break;    

    // --- ADMINISTRATION ---
    case '/admin':
    case '/admin/login':
        (new App\Controllers\AuthController())->login();
        break;
        
    case '/admin/dashboard':
        (new App\Controllers\AdminController())->index();
        break;

    case '/admin/blog':
        (new App\Controllers\AdminController())->listArticles();
        break;

    case '/admin/blog/create':
        (new App\Controllers\AdminController())->createArticle();
        break;

    case '/admin/volunteers':
        (new App\Controllers\AdminController())->listVolunteers();
        break;

    case '/admin/comments':
        (new App\Controllers\AdminController())->listComments();
        break;
    
    case '/comment/add': // Route invisible qui traite l'envoi
        (new App\Controllers\BlogController())->addComment();
        break;
    
    // Ajoute aussi les routes pour les nouvelles pages admin
    case '/admin/likes':
        (new App\Controllers\AdminController())->listLikes();
        break;
    case '/admin/finances':
        (new App\Controllers\AdminController())->listFinances();
        break;
        
    case '/contact':
        require_once ROOT_PATH . '/views/contact.php'; // On appelle la vue directement pour simplifier
        break;
        
    // ACTIONS PUBLIQUES
    case '/action/like':
        (new App\Controllers\BlogController())->likeArticle();
        break;
        
    case '/action/comment':
        (new App\Controllers\BlogController())->addComment();
        break;
        
    // ACTIONS ADMIN (SUPPRESSION)
    case '/admin/comment/delete':
        (new App\Controllers\AdminController())->deleteComment();
        break;    

    // --- ERREUR 404 ---
    default:
        http_response_code(404);
        echo "<h1 style='fontfamily:sansserif; textalign:center; margintop:50px;'>Erreur 404</h1> - index.php:157";
        echo "<p style='textalign:center;'>La page <strong>$uri</strong> n'existe pas.</p> - index.php:158";
        break;
}