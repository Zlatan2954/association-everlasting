<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Association Everlasting Impact | Agir pour l'avenir</title>
    <link rel="stylesheet" href="/assets/css/variables.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: white; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .logo img { height: 50px; }
        .nav-links { display: flex; gap: 30px; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--color-secondary); font-weight: 600; transition: 0.3s; }
        .nav-links a:hover { color: var(--color-primary); }

        /* Hero Section */
        .hero { 
            height: 80vh; 
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('/assets/images/hero-bg.jpg') center/cover;
            display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: white; padding: 0 10%;
        }
        .hero h1 { font-size: 3.5rem; margin-bottom: 1rem; }
        .btn-cta { background: var(--color-primary); color: white; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; font-size: 1.1rem; box-shadow: 0 4px 15px rgba(30,136,229,0.4); }

        /* Grid Articles */
        .section-title { text-align: center; margin: 4rem 0 2rem; }
        .posts-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; padding: 0 5%; }
        .post-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow-card); transition: 0.3s; }
        .post-card:hover { transform: translateY(-10px); }
        .post-img { width: 100%; height: 200px; object-fit: cover; }
        .post-body { padding: 1.5rem; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo"><img src="/assets/images/logo.png" alt="Logo"></div>
    <ul class="nav-links">
        <li><a href="/">Accueil</a></li>
        <li><a href="/blog">Actualités</a></li>
        <li><a href="/don" style="color: var(--color-primary);">Faire un don</a></li>
        <li><a href="/admin/login"><i class="fas fa-lock"></i> Staff</a></li>
    </ul>
</nav>

<header class="hero">
    <h1>Bâtissons un impact durable ensemble.</h1>
    <p style="font-size: 1.2rem; margin-bottom: 2rem;">Chaque geste compte pour transformer la vie de milliers de personnes.</p>
    <a href="/don" class="btn-cta">Soutenir notre mission</a>
</header>

<section id="blog">
    <h2 class="section-title">Dernières Actualités</h2>
    <div class="posts-grid">
        <?php foreach($latestPosts as $post): ?>
        <article class="post-card">
            <img src="/assets/uploads/posts/<?= $post['featured_image'] ?>" class="post-img">
            <div class="post-body">
                <small style="color: var(--color-primary); font-weight: bold;"><?= $post['category_name'] ?></small>
                <h3 style="margin: 10px 0;"><?= $post['title'] ?></h3>
                <p style="color: #666; font-size: 0.9rem;"><?= substr(strip_tags($post['content']), 0, 100) ?>...</p>
                <a href="/article/<?= $post['slug'] ?>" style="color: var(--color-secondary); font-weight: bold; text-decoration: none;">Lire la suite →</a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<footer style="background: var(--color-secondary); color: white; padding: 3rem 5%; margin-top: 5rem; text-align: center;">
    <p>&copy; 2024 Association Everlasting Impact. Tous droits réservés.</p>
</footer>

</body>
</html>