<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration | Everlasting</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --blue: #1e3c72; --light-blue: #2a5298; --bg: #f4f7fa; --white: #fff; --text: #333; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); }

        /* HEADER PREMIUM */
        .top-nav { background: linear-gradient(135deg, var(--blue), var(--light-blue)); padding: 0 40px; height: 70px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(30,60,114,0.2); }
        .logo { color: white; font-weight: bold; font-size: 1.2rem; display: flex; align-items: center; gap: 10px; }
        .logo img { height: 35px; background: white; border-radius: 50%; padding: 2px; }
        
        .nav-links { display: flex; gap: 5px; height: 100%; }
        .nav-item { color: rgba(255,255,255,0.8); text-decoration: none; padding: 0 20px; display: flex; align-items: center; gap: 8px; transition: 0.3s; font-size: 0.95rem; border-bottom: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; border-bottom-color: #4facfe; }

        /* CONTENU */
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        
        /* HEADER DE SECTION AVEC BOUTON */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-title h1 { margin: 0; font-size: 1.8rem; color: var(--blue); }
        .page-title p { margin: 5px 0 0; color: #777; }
        
        .btn-main { background: #27ae60; color: white; text-decoration: none; padding: 12px 25px; border-radius: 50px; font-weight: 600; box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3); transition: transform 0.2s; }
        .btn-main:hover { transform: translateY(-2px); background: #2ecc71; }

        /* CARTE & TABLEAU MODERNE */
        .card { background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; padding: 0; }
        
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8f9fa; }
        th { text-align: left; padding: 20px; font-size: 0.85rem; text-transform: uppercase; color: #888; font-weight: 700; }
        td { padding: 20px; border-bottom: 1px solid #f1f1f1; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #fafafa; }

        /* STYLE DES CELLULES */
        .title-cell { font-weight: 600; font-size: 1rem; color: var(--blue); }
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .status-published { background: #e8f5e9; color: #2e7d32; }
        .status-draft { background: #fff3e0; color: #ef6c00; }
        
        .actions a { color: #b0bec5; margin-left: 10px; font-size: 1.1rem; transition: 0.2s; }
        .actions a:hover { color: var(--blue); }
        .actions a.del:hover { color: #e74c3c; }
    </style>
</head>
<body>

    <div class="top-nav">
        <div class="logo">
            <img src="/association-everlasting/public/assets/img/logo.png" alt="Logo">
            Admin Panel
        </div>
        <nav class="nav-links">
            <a href="/association-everlasting/public/index.php/admin/dashboard" class="nav-item">Vue d'ensemble</a>
            <a href="/association-everlasting/public/index.php/admin/blog" class="nav-item active">Blog</a>
            <a href="/association-everlasting/public/index.php/admin/volunteers" class="nav-item">Volontaires</a>
            <a href="/association-everlasting/public/index.php/admin/comments" class="nav-item">Commentaires</a>
        </nav>
        <a href="/association-everlasting/public/index.php/admin/login" style="color:rgba(255,255,255,0.7);"><i class="fas fa-power-off"></i></a>
    </div>

    <div class="container">
        <div class="page-header">
            <div class="page-title">
                <h1>Articles du Blog</h1>
                <p>Gérez vos actualités et missions</p>
            </div>
            <a href="/association-everlasting/public/index.php/admin/blog/create" class="btn-main">
                <i class="fas fa-plus"></i> Nouvel Article
            </a>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th width="50%">Article</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($articles)): foreach($articles as $a): ?>
                    <tr>
                        <td><span class="title-cell"><?= htmlspecialchars($a['title']) ?></span></td>
                        <td style="color:#666;"><?= $a['date'] ?></td>
                        <td><span class="status-badge <?= strpos($a['status'], 'Publié') !== false ? 'status-published' : 'status-draft' ?>"><?= $a['status'] ?></span></td>
                        <td class="actions" style="text-align:right">
                            <a href="#"><i class="fas fa-edit"></i></a>
                            <a href="#" class="del"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>