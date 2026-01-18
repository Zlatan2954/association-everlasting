<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Likes & Partages | Everlasting Admin</title>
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
        .panel { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; }
        
        /* LISTE DES LIKES */
        .interaction-row { display: flex; align-items: center; padding: 20px; border-bottom: 1px solid #f5f5f5; transition:0.2s; }
        .interaction-row:hover { background: #f9f9f9; }
        .user-avatar { width: 45px; height: 45px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #555; margin-right: 15px; }
        .interaction-info { flex: 1; }
        .interaction-date { font-size: 0.85rem; color: #999; }
        
        .icon-heart { color: #e53935; margin-right: 5px; }
        .icon-share { color: #1e88e5; margin-right: 5px; }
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
            <a href="/association-everlasting/public/index.php/admin/likes" class="nav-item active">Likes</a>
            <a href="/association-everlasting/public/index.php/admin/finances" class="nav-item">Finances</a>
            <a href="/association-everlasting/public/index.php/admin/comments" class="nav-item">Avis</a>
        </nav>
        <a href="/association-everlasting/public/index.php/admin/login" style="color:rgba(255,255,255,0.7);"><i class="fas fa-power-off"></i></a>
    </div>

    <div class="container">
        <h1 style="color:var(--blue); margin-bottom:10px;">Engagement Communautaire</h1>
        <p style="color:#666; margin-bottom:30px;">Dernières interactions sur vos articles.</p>

        <div class="panel">
            <?php if(!empty($interactions)): foreach($interactions as $i): ?>
            <div class="interaction-row">
                <div class="user-avatar"><?= substr($i['user'], 0, 1) ?></div>
                <div class="interaction-info">
                    <div style="margin-bottom:4px;">
                        <strong><?= $i['user'] ?></strong> 
                        <?php if($i['action'] == 'A aimé'): ?>
                            <span style="color:#e53935; background:#ffebee; padding:2px 8px; border-radius:10px; font-size:0.8rem; margin-left:10px;"><i class="fas fa-heart"></i> a aimé</span>
                        <?php else: ?>
                            <span style="color:#1976D2; background:#E3F2FD; padding:2px 8px; border-radius:10px; font-size:0.8rem; margin-left:10px;"><i class="fas fa-share"></i> a partagé</span>
                        <?php endif; ?>
                    </div>
                    <div style="font-size:0.9rem; color:#444;">
                        Article concerné : <em><?= $i['article'] ?></em>
                    </div>
                </div>
                <div class="interaction-date"><?= $i['date'] ?></div>
            </div>
            <?php endforeach; endif; ?>

            <?php if(empty($interactions)): ?>
                <div style="padding:40px; text-align:center; color:#999;">Aucune interaction récente.</div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>