<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Association Everlasting Impact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #fdfdfd; }
        
        /* --- NAVIGATION --- */
        .navbar { background: linear-gradient(90deg, #1e3c72, #2a5298); padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; color: white; }
        .nav-logo { display: flex; align-items: center; gap: 10px; font-weight: bold; font-size: 1.2rem; }
        .nav-logo img { height: 40px; }
        .nav-links a { color: rgba(255,255,255,0.9); text-decoration: none; margin-left: 20px; font-size: 0.95rem; transition: 0.3s; }
        .nav-links a:hover { color: white; text-decoration: underline; }
        .btn-donate-nav { background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 4px; }

        /* --- HERO SECTION (Grande Image) --- */
        .hero {
            position: relative;
            height: 500px;
            background: url('https://images.unsplash.com/photo-1593113598332-cd288d649433?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 0 10%;
        }
        /* Le filtre bleu par dessus l'image */
        .hero-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to right, rgba(30, 60, 114, 0.8), rgba(42, 82, 152, 0.4));
        }
        .hero-content { position: relative; z-index: 2; color: white; max-width: 600px; }
        .hero h1 { font-size: 3rem; margin-bottom: 10px; line-height: 1.2; }
        .hero p { font-size: 1.2rem; margin-bottom: 30px; opacity: 0.9; }
        .btn-hero { background: white; color: #1e3c72; padding: 12px 30px; text-decoration: none; font-weight: bold; border-radius: 5px; transition: 0.3s; }
        .btn-hero:hover { background: #f1f1f1; }

        /* --- STATS BAR (Bandeau bleu avec chiffres) --- */
        .stats-bar {
            display: flex; justify-content: center; gap: 20px;
            margin-top: -50px; position: relative; z-index: 3; padding: 0 5%; flex-wrap: wrap;
        }
        .stat-box {
            background: linear-gradient(135deg, #2196F3, #1976D2);
            color: white; padding: 20px 30px; border-radius: 8px;
            text-align: center; flex: 1; min-width: 150px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .stat-number { font-size: 2.5rem; font-weight: bold; display: block; }
        .stat-label { font-size: 0.9rem; text-transform: uppercase; opacity: 0.8; }
        
        /* --- SECTION ACTIVITÉS (Blog Grid) --- */
        .section-title { text-align: center; color: #1e3c72; font-size: 2rem; margin: 60px 0 30px 0; }
        .grid-container {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;
            padding: 0 10% 60px 10%;
        }
        .activity-card {
            background: white; border-radius: 10px; overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: transform 0.3s;
        }
        .activity-card:hover { transform: translateY(-5px); }
        .activity-img { width: 100%; height: 200px; object-fit: cover; }
        .activity-body { padding: 25px; }
        .activity-title { color: #1e3c72; font-size: 1.4rem; margin: 0 0 10px 0; }
        .activity-desc { color: #666; line-height: 1.6; font-size: 0.95rem; margin-bottom: 20px; }
        
        /* INTERACTIONS (Like, Share, Comment) */
        .interactions { display: flex; border-top: 1px solid #eee; padding-top: 15px; justify-content: space-between; }
        .action-btn { background: none; border: none; cursor: pointer; color: #7f8c8d; font-size: 0.9rem; display: flex; align-items: center; gap: 5px; transition: 0.2s; }
        .action-btn:hover { color: #1e3c72; }
        .action-btn.liked { color: #e74c3c; }

    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">
            <img src="/association-everlasting/public/assets/img/logo.png" alt="Logo">
            Association Everlasting Impact
        </div>
        <div class="nav-links">
            <a href="/association-everlasting/public/">Accueil</a>
            <a href="/association-everlasting/public/index.php/about">À propos de nous</a>
            <a href="/association-everlasting/public/index.php/activites">Activités</a>
            <a href="/association-everlasting/public/index.php/don" class="btn-donate-nav"><i class="fas fa-check-square"></i> Faire un don</a>
            <a href="/association-everlasting/public/index.php/admin/login" style="border: 1px solid rgba(255,255,255,0.5); padding: 8px 15px; border-radius: 20px; margin-left: 10px;">
                <i class="fas fa-user-circle"></i> Espace Membre
            </a>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Bienvenue sur<br>Association Everlasting Impact</h1>
            <p>Agir ensemble pour un monde meilleur. Découvrez nos actions et rejoignez le mouvement humanitaire.</p>
            <a href="#" class="btn-hero">Découvrir nos actions</a>
        </div>
    </div>

    <div class="stats-bar">
        <div class="stat-box">
            <i class="fas fa-hand-holding-heart" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <span class="stat-number">245</span>
            <span class="stat-label">Dons Reçus</span>
        </div>
        <div class="stat-box">
            <span class="stat-number">18,750€</span>
            <span class="stat-label">Fonds Récoltés</span>
        </div>
        <div class="stat-box">
            <span class="stat-number">128</span>
            <span class="stat-label">Volontaires</span>
        </div>
        <div class="stat-box">
            <span class="stat-number">12</span>
            <span class="stat-label">Pays Aidés</span>
        </div>
    </div>

    <h2 class="section-title">Nos Activités Récentes</h2>
    
    <div class="grid-container">
        
        <div class="activity-card">
            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="activity-img" alt="Action">
            <div class="activity-body">
                <h3 class="activity-title">Aide humanitaire au Cameroun</h3>
                <p class="activity-desc">Distribution de kits scolaires et alimentaires dans les zones rurales. Merci à tous nos donateurs pour leur soutien incroyable.</p>
                
                <div class="interactions">
                    <button class="action-btn" onclick="this.classList.toggle('liked')">
                        <i class="fas fa-heart"></i> 45 Likes
                    </button>
                    <button class="action-btn">
                        <i class="fas fa-comment"></i> 12 Com.
                    </button>
                    <button class="action-btn">
                        <i class="fas fa-share"></i> Partager
                    </button>
                </div>
            </div>
        </div>

        <div class="activity-card">
            <img src="https://images.unsplash.com/photo-1599059813005-11265ba4b4ce?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="activity-img" alt="Don">
            <div class="activity-body">
                <h3 class="activity-title">Campagne de vaccination</h3>
                <p class="activity-desc">Notre équipe médicale est sur le terrain pour assurer la santé des plus jeunes. Un geste simple qui sauve des vies.</p>
                
                <div class="interactions">
                    <button class="action-btn">
                        <i class="far fa-heart"></i> 128 Likes
                    </button>
                    <button class="action-btn">
                        <i class="fas fa-comment"></i> 34 Com.
                    </button>
                    <button class="action-btn">
                        <i class="fas fa-share"></i> Partager
                    </button>
                </div>
            </div>
        </div>

    </div>

    <div style="background: #1e3c72; color: white; padding: 50px 20px;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
            
            <div>
                <h3 style="border-bottom: 2px solid #2ecc71; display: inline-block; padding-bottom: 10px;">Everlasting Impact</h3>
                <p style="opacity: 0.8; line-height: 1.6;">
                    Agir ensemble pour un avenir meilleur. Nous intervenons dans l'éducation, la santé et l'urgence humanitaire.
                </p>
            </div>

            <div>
                <h3>Liens Rapides</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="/association-everlasting/public/" style="color: white; text-decoration: none; opacity: 0.8;">Accueil</a></li>
                    <li style="margin-bottom: 10px;"><a href="/association-everlasting/public/index.php/about" style="color: white; text-decoration: none; opacity: 0.8;">À propos</a></li>
                    <li style="margin-bottom: 10px;"><a href="/association-everlasting/public/index.php/activites" style="color: white; text-decoration: none; opacity: 0.8;">Nos Activités</a></li>
                    <li style="margin-bottom: 10px;"><a href="/association-everlasting/public/index.php/don" style="color: #2ecc71; text-decoration: none; font-weight: bold;">Faire un don</a></li>
                </ul>
            </div>

            <div>
                <h3>Nous Suivre</h3>
                <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                    <a href="https://facebook.com" target="_blank" style="color: white; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                    <a href="https://twitter.com" target="_blank" style="color: white; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank" style="color: white; font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank" style="color: white; font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                </div>
                <a href="/association-everlasting/public/index.php/contact" style="background: white; color: #1e3c72; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Nous contacter</a>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; font-size: 0.9rem; opacity: 0.6;">
            &copy; 2026 Association Everlasting Impact. Tous droits réservés.
        </div>
    </div>

</body>
</html>