<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commentaires | Everlasting Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --blue: #1e3c72; --light-blue: #2a5298; --bg: #f4f7fa; --white: #fff; --text: #333; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); }

        /* HEADER PRO */
        .top-nav { background: linear-gradient(135deg, var(--blue), var(--light-blue)); padding: 0 40px; height: 70px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(30,60,114,0.2); position: sticky; top: 0; z-index: 100; }
        .logo { color: white; font-weight: bold; font-size: 1.2rem; display: flex; align-items: center; gap: 10px; }
        .logo img { height: 35px; background: white; border-radius: 50%; padding: 2px; }
        
        .nav-links { display: flex; gap: 5px; height: 100%; }
        .nav-item { color: rgba(255,255,255,0.8); text-decoration: none; padding: 0 20px; display: flex; align-items: center; gap: 8px; transition: 0.3s; font-size: 0.95rem; border-bottom: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; border-bottom-color: #4facfe; }

        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        
        /* LISTE COMMENTAIRES STYLE FLUX */
        .comment-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); display: flex; gap: 20px; }
        .avatar { width: 50px; height: 50px; background: #e3f2fd; color: var(--blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.2rem; flex-shrink: 0; }
        
        .comment-content { flex: 1; }
        .comment-meta { margin-bottom: 8px; display: flex; justify-content: space-between; }
        .author-name { font-weight: bold; color: #333; }
        .date { color: #999; font-size: 0.85rem; }
        .article-ref { background: #f5f5f5; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; color: #666; margin-left: 10px; }
        
        .message { color: #555; line-height: 1.5; background: #fafafa; padding: 15px; border-radius: 8px; }
        
        .actions { margin-top: 10px; display: flex; gap: 15px; }
        /* Modification ici pour que le lien ressemble à un bouton */
        .btn-act { border: none; background: none; cursor: pointer; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 5px; text-decoration: none; }
        .btn-approve { color: #2ecc71; }
        .btn-delete { color: #e74c3c; }
        .btn-act:hover { text-decoration: underline; }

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
            <a href="/association-everlasting/public/index.php/admin/blog" class="nav-item">Blog</a>
            <a href="/association-everlasting/public/index.php/admin/likes" class="nav-item">Likes</a>
            <a href="/association-everlasting/public/index.php/admin/finances" class="nav-item">Finances</a>
            <a href="/association-everlasting/public/index.php/admin/comments" class="nav-item active">Avis</a>
        </nav>
        <a href="/association-everlasting/public/index.php/admin/login" style="color:rgba(255,255,255,0.7);"><i class="fas fa-power-off"></i></a>
    </div>

    <div class="container">
        <h1 style="color:var(--blue); margin-bottom:30px;">Derniers Avis & Commentaires</h1>

        <?php if(!empty($comments)): foreach($comments as $c): ?>
        <div class="comment-card">
            <div class="avatar"><?= substr($c['author'], 0, 1) ?></div>
            <div class="comment-content">
                <div class="comment-meta">
                    <div>
                        <span class="author-name"><?= htmlspecialchars($c['author']) ?></span>
                        <span class="article-ref"><i class="fas fa-newspaper"></i> <?= htmlspecialchars($c['article'] ?? 'Article') ?></span>
                    </div>
                    <span class="date"><?= $c['date'] ?></span>
                </div>
                
                <div class="message">
                    "<?= htmlspecialchars($c['text']) ?>"
                </div>

                <div class="actions">
                    <button class="btn-act btn-approve" onclick="alert('Commentaire validé !')"><i class="fas fa-check"></i> Valider</button>
                    
                    <a href="/association-everlasting/public/index.php/admin/comment/delete?id=<?= $c['id'] ?>" class="btn-act btn-delete" onclick="return confirm('Voulez-vous vraiment supprimer ce commentaire ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; endif; ?>

        <?php if(empty($comments)): ?>
            <div style="text-align:center; padding:50px; color:#999; background:white; border-radius:10px;">
                <i class="far fa-comments" style="font-size:3rem; margin-bottom:10px;"></i><br>
                Aucun commentaire en attente.
            </div>
        <?php endif; ?>

    </div>

</body>
</html>