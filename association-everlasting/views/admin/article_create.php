<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvel Article | Everlasting Admin</title>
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

        /* FORMULAIRE */
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .form-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        
        h1 { color: var(--blue); margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 30px; font-size: 1.5rem; }
        
        .form-group { margin-bottom: 25px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 1rem; transition: 0.3s; }
        input[type="text"]:focus, textarea:focus { border-color: var(--blue); outline: none; box-shadow: 0 0 0 3px rgba(30,60,114,0.1); }
        
        textarea { height: 200px; resize: vertical; }
        
        .btn-submit { background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; border: none; padding: 15px 30px; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; width: 100%; transition: 0.3s; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(39,174,96,0.3); }

        .btn-back { display: inline-block; margin-bottom: 20px; color: #666; text-decoration: none; font-size: 0.9rem; }
        .btn-back:hover { color: var(--blue); }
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
            <a href="/association-everlasting/public/index.php/admin/likes" class="nav-item">Likes</a>
            <a href="/association-everlasting/public/index.php/admin/finances" class="nav-item">Finances</a>
            <a href="/association-everlasting/public/index.php/admin/comments" class="nav-item">Avis</a>
        </nav>
        <a href="/association-everlasting/public/index.php/admin/login" style="color:rgba(255,255,255,0.7);"><i class="fas fa-power-off"></i></a>
    </div>

    <div class="container">
        <a href="/association-everlasting/public/index.php/admin/blog" class="btn-back"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
        
        <div class="form-card">
            <h1><i class="fas fa-pen-nib"></i> Rédiger un nouvel article</h1>

            <?php if (!empty($message)): ?>
                <div style="background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:8px; margin-bottom:20px; border:1px solid #c8e6c9;">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <form action="/association-everlasting/public/index.php/admin/blog/create" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Titre de l'article</label>
                    <input type="text" name="title" required placeholder="Ex: Mission Humanitaire à Douala...">
                </div>

                <div class="form-group">
                    <label>Média de couverture (Image/Vidéo)</label>
                    <input type="file" name="media" accept="image/*,video/*">
                    <small style="color:#888;">Optionnel - JPG, PNG ou MP4</small>
                </div>

                <div class="form-group">
                    <label>Contenu</label>
                    <textarea name="content" required placeholder="Écrivez votre texte ici..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Publier l'article</button>
            </form>
        </div>
    </div>

</body>
</html>