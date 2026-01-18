<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos Activités | Everlasting Impact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #1e3c72; --secondary: #2a5298; --accent: #2ecc71; --text: #333; --bg: #f4f7fa; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: var(--bg); color: var(--text); }

        /* HEADER & NAV (Le même que sur l'accueil) */
        header { background: var(--primary); padding: 15px 0; color: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
        .logo { font-size: 1.5rem; font-weight: bold; display: flex; align-items: center; gap: 10px; }
        .logo img { height: 40px; background: white; border-radius: 50%; padding: 2px; }
        .nav-links a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: var(--accent); }
        .btn-don { background: var(--accent); padding: 8px 20px; border-radius: 20px; color: white; font-weight: bold; }
        .btn-don:hover { background: #27ae60; }

        /* GRID DES ARTICLES */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .section-title { text-align: center; margin-bottom: 40px; color: var(--primary); }
        .section-title h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .section-title p { color: #666; max-width: 600px; margin: 0 auto; }

        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }

        /* CARTE PRO */
        .card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s ease; display: flex; flex-direction: column; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.1); }
        
        .card-img-wrapper { position: relative; height: 220px; overflow: hidden; }
        .card-img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .card:hover .card-img { transform: scale(1.05); }
        
        /* BADGE CATEGORIE (Nouveau) */
        .category-badge { position: absolute; top: 15px; left: 15px; background: var(--accent); color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }

        .card-body { padding: 25px; flex: 1; display: flex; flex-direction: column; }
        .card-meta { display: flex; justify-content: space-between; color: #999; font-size: 0.85rem; margin-bottom: 10px; }
        
        .card-title { font-size: 1.4rem; margin: 0 0 10px 0; color: var(--primary); line-height: 1.3; }
        .card-text { color: #666; line-height: 1.6; font-size: 0.95rem; margin-bottom: 20px; flex-grow: 1; }

        /* BARRE DE PROGRESSION FICTIVE (Pour faire ONG) */
        .progress-container { margin-bottom: 20px; }
        .progress-label { display: flex; justify-content: space-between; font-size: 0.8rem; font-weight: bold; color: #555; margin-bottom: 5px; }
        .progress-bar { width: 100%; height: 6px; background: #eee; border-radius: 3px; overflow: hidden; }
        .progress-fill { height: 100%; background: var(--primary); width: 65%; border-radius: 3px; }

        .card-footer { border-top: 1px solid #f0f0f0; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; margin-top: auto; }
        
        .likes { color: #e74c3c; cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 5px; text-decoration: none; transition: 0.2s; }
        .likes:hover { transform: scale(1.1); }

        .btn-read-more { color: var(--primary); text-decoration: none; font-weight: bold; font-size: 0.9rem; display: flex; align-items: center; gap: 5px; transition: 0.2s; }
        .btn-read-more:hover { gap: 8px; color: var(--secondary); }

        /* FORMULAIRE COMMENTAIRE MINIMALISTE */
        .quick-comment { margin-top: 15px; background: #f8f9fa; padding: 10px; border-radius: 8px; }
        .quick-comment input { width: 100%; border: 1px solid #ddd; padding: 8px; border-radius: 4px; box-sizing: border-box; margin-bottom: 5px; font-size: 0.85rem; }
        .quick-comment button { width: 100%; background: var(--secondary); color: white; border: none; padding: 6px; border-radius: 4px; cursor: pointer; font-size: 0.8rem; }

    </style>
</head>
<body>

    <header>
        <div class="nav-container">
            <div class="logo">
                <img src="/association-everlasting/public/assets/img/logo.png" onerror="this.src='https://cdn-icons-png.flaticon.com/512/1006/1006771.png'" alt="Logo">
                Everlasting Impact
            </div>
            <nav class="nav-links">
                <a href="/association-everlasting/public/">Accueil</a>
                <a href="/association-everlasting/public/index.php/about">À propos</a>
                <a href="/association-everlasting/public/index.php/activites" style="color:var(--accent);">Nos Activités</a>
                <a href="/association-everlasting/public/index.php/don" class="btn-don">Faire un don</a>
                <a href="/association-everlasting/public/index.php/admin/login" style="opacity:0.6; font-size:0.9rem;"><i class="fas fa-lock"></i></a>
            </nav>
        </div>
    </header>

    <div class="container">
        
        <div class="section-title">
            <h1>Nos Actions sur le Terrain</h1>
            <p>Découvrez comment vos dons changent des vies au quotidien. Suivez nos dernières missions et participez à l'impact.</p>
        </div>

        <div class="grid">
            <?php 
            // On vérifie si $articles existe, sinon tableau vide pour éviter erreur
            $articles = $articles ?? []; 
            
            if(empty($articles)): ?>
                <div style="text-align:center; grid-column:1/-1; padding:50px; color:#777;">
                    <h2><i class="fas fa-spinner fa-spin"></i> Chargement des articles...</h2>
                    <p>Si rien ne s'affiche, vérifiez votre base de données.</p>
                </div>
            <?php else: foreach($articles as $article): ?>
            
            <div class="card">
                <div class="card-img-wrapper">
                    <span class="category-badge"><?= htmlspecialchars($article['category'] ?? 'Action') ?></span>
                    <img src="<?= htmlspecialchars($article['image']) ?>" class="card-img" alt="Image Article">
                </div>
                
                <div class="card-body">
                    <div class="card-meta">
                        <span><i class="far fa-calendar-alt"></i> <?= $article['date'] ?></span>
                        <span><i class="far fa-user"></i> Admin</span>
                    </div>

                    <h3 class="card-title"><?= htmlspecialchars($article['title']) ?></h3>
                    
                    <p class="card-text">
                        <?= substr(htmlspecialchars($article['content']), 0, 120) ?>...
                    </p>
                    
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>Financement</span>
                            <span>65%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill"></div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <a href="#" class="btn-read-more">Lire l'article <i class="fas fa-arrow-right"></i></a>
                        
                        <a href="/association-everlasting/public/index.php/action/like?id=<?= $article['id'] ?>" class="likes">
                            <i class="fas fa-heart"></i> 
                            <span><?= $article['likes'] ?? 0 ?></span>
                        </a>
                    </div>

                    <div class="quick-comment">
                        <form action="/association-everlasting/public/index.php/action/comment" method="POST">
                            <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                            <input type="text" name="author" placeholder="Votre nom" required>
                            <div style="display:flex; gap:5px;">
                                <input type="text" name="comment" placeholder="Un mot de soutien ?" required style="margin:0;">
                                <button type="submit"><i class="fas fa-paper-plane"></i></button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>

    </div>

    <div style="text-align:center; padding:40px; color:#888; font-size:0.9rem; margin-top:50px;">
        &copy; 2026 Association Everlasting Impact. <br>Agir ensemble pour un avenir meilleur.
    </div>

</body>
</html>