<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>À propos de nous | Everlasting Impact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #f9f9f9; color: #333; }
        
        /* NAVIGATION (Identique à l'accueil) */
        .navbar { background: linear-gradient(90deg, #1e3c72, #2a5298); padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; color: white; }
        .nav-logo { display: flex; align-items: center; gap: 10px; font-weight: bold; font-size: 1.2rem; }
        .nav-logo img { height: 40px; }
        .nav-links a { color: rgba(255,255,255,0.9); text-decoration: none; margin-left: 20px; font-size: 0.95rem; transition: 0.3s; }
        .nav-links a:hover { color: white; text-decoration: underline; }
        .btn-donate-nav { background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 4px; }

        /* HEADER PAGE */
        .page-header {
            background: url('https://images.unsplash.com/photo-1559027615-cd4628902d4a?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover;
            height: 300px;
            display: flex; align-items: center; justify-content: center;
            position: relative;
        }
        .overlay { position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(30, 60, 114, 0.7); }
        .header-content { position: relative; z-index: 2; color: white; text-align: center; }
        .header-content h1 { font-size: 2.5rem; margin-bottom: 10px; }

        /* CONTENU */
        .container { max-width: 1000px; margin: 50px auto; padding: 0 20px; }
        .mission-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); text-align: center; margin-bottom: 50px; }
        .mission-box i { font-size: 3rem; color: #1e3c72; margin-bottom: 20px; }
        
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
        .member-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; }
        .member-img { width: 100%; height: 250px; object-fit: cover; }
        .member-info { padding: 20px; }
        .member-name { font-weight: bold; color: #1e3c72; font-size: 1.1rem; display: block; }
        .member-role { color: #777; font-size: 0.9rem; }

        .footer { background: #333; color: white; text-align: center; padding: 20px; margin-top: 50px; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">
            <img src="/association-everlasting/public/assets/img/logo.png" alt="Logo">
            Everlasting Impact
        </div>
        <div class="nav-links">
            <a href="/association-everlasting/public/">Accueil</a>
            <a href="/association-everlasting/public/index.php/about" style="font-weight:bold; text-decoration:underline;">À propos de nous</a>
            <a href="/association-everlasting/public/index.php/activites">Activités</a>
            <a href="/association-everlasting/public/index.php/don" class="btn-donate-nav">Faire un don</a>
        </div>
    </nav>

    <div class="page-header">
        <div class="overlay"></div>
        <div class="header-content">
            <h1>Notre Histoire & Notre Mission</h1>
            <p>Découvrez qui se cache derrière Everlasting Impact</p>
        </div>
    </div>

    <div class="container">
        <div class="mission-box">
            <i class="fas fa-bullseye"></i>
            <h2 style="color:#1e3c72;">Notre Mission</h2>
            <p style="line-height: 1.6; color: #555;">
                Fondée en 2024, l'Association Everlasting Impact a pour but d'apporter une aide concrète et durable aux populations défavorisées. 
                Nous croyons que chaque petit geste compte et que la solidarité est la clé d'un avenir meilleur. 
                De l'éducation à la santé, en passant par l'aide alimentaire, nos équipes sont sur le terrain chaque jour.
            </p>
        </div>

        <h2 style="text-align:center; color:#1e3c72; margin-bottom:30px;">Notre Équipe</h2>
        <div class="team-grid">
            <div class="member-card">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="member-img" alt="Président">
                <div class="member-info">
                    <span class="member-name">Christopher Martin</span>
                    <span class="member-role">Président Fondateur</span>
                </div>
            </div>
            <div class="member-card">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="member-img" alt="Directrice">
                <div class="member-info">
                    <span class="member-name">Sophie Dubois</span>
                    <span class="member-role">Directrice des Opérations</span>
                </div>
            </div>
            <div class="member-card">
                <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="member-img" alt="Responsable">
                <div class="member-info">
                    <span class="member-name">Marc Lefevre</span>
                    <span class="member-role">Responsable Partenariats</span>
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