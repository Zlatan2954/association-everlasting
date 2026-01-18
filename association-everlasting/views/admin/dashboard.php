<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Everlasting Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --blue: #1e3c72; --light-blue: #2a5298; --bg: #f4f7fa; --white: #fff; --text: #333; --green: #2ecc71; --orange: #f39c12; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); }

        /* --- HEADER PRO (Le même que Blog) --- */
        .top-nav { background: linear-gradient(135deg, var(--blue), var(--light-blue)); padding: 0 40px; height: 70px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(30,60,114,0.2); position: sticky; top: 0; z-index: 100; }
        .logo { color: white; font-weight: bold; font-size: 1.2rem; display: flex; align-items: center; gap: 10px; }
        .logo img { height: 35px; background: white; border-radius: 50%; padding: 2px; }
        
        .nav-links { display: flex; gap: 5px; height: 100%; }
        .nav-item { color: rgba(255,255,255,0.8); text-decoration: none; padding: 0 20px; display: flex; align-items: center; gap: 8px; transition: 0.3s; font-size: 0.95rem; border-bottom: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; border-bottom-color: #4facfe; }

        /* --- CONTENU DASHBOARD --- */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .welcome-banner { margin-bottom: 30px; }
        .welcome-banner h1 { margin: 0; color: var(--blue); font-size: 1.8rem; }
        .welcome-banner p { color: #666; margin-top: 5px; }

        /* CARTES STATS */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: transform 0.3s; display: flex; justify-content: space-between; align-items: center; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-info h3 { margin: 0 0 5px 0; color: #888; font-size: 0.9rem; text-transform: uppercase; }
        .stat-info .number { font-size: 2rem; font-weight: bold; color: var(--blue); margin: 0; }
        .stat-icon { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }

        /* GRAPHIQUE & INFO */
        .dashboard-row { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
        .panel { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .panel h3 { margin-top: 0; color: var(--blue); border-bottom: 1px solid #eee; padding-bottom: 15px; }

        /* LISTE RAPIDE */
        .quick-list { list-style: none; padding: 0; }
        .quick-list li { padding: 12px 0; border-bottom: 1px solid #f9f9f9; display: flex; justify-content: space-between; align-items: center; }
        .quick-list li:last-child { border-bottom: none; }
        
        /* RESPONSIVE */
        @media (max-width: 900px) { .dashboard-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <div class="top-nav">
        <div class="logo">
            <img src="/association-everlasting/public/assets/img/logo.png" alt="Logo">
            Admin Panel
        </div>
        <nav class="nav-links">
            <a href="/association-everlasting/public/index.php/admin/dashboard" class="nav-item active"><i class="fas fa-chart-pie"></i> Vue d'ensemble</a>
            <a href="/association-everlasting/public/index.php/admin/blog" class="nav-item"><i class="fas fa-newspaper"></i> Blog</a>
            <a href="/association-everlasting/public/index.php/admin/likes" class="nav-item"><i class="fas fa-heart"></i> Likes</a>
            <a href="/association-everlasting/public/index.php/admin/finances" class="nav-item"><i class="fas fa-donate"></i> Finances</a>
            <a href="/association-everlasting/public/index.php/admin/comments" class="nav-item"><i class="fas fa-comments"></i> Avis</a>
        </nav>
        <a href="/association-everlasting/public/index.php/admin/login" style="color:rgba(255,255,255,0.7);"><i class="fas fa-power-off"></i></a>
    </div>

    <div class="container">
        <div class="welcome-banner">
            <h1>Tableau de Bord</h1>
            <p>Bienvenue, Administrateur. Voici ce qu'il se passe aujourd'hui.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Dons</h3>
                    <p class="number"><?= number_format($totalDons ?? 0, 2, ',', ' ') ?> €</p>
                    <small style="color:var(--green);">+12% ce mois</small>
                </div>
                <div class="stat-icon" style="background:#e8f5e9; color:var(--green);"><i class="fas fa-hand-holding-usd"></i></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Volontaires</h3>
                    <p class="number"><?= $newVolunteers ?? 0 ?></p>
                    <small style="color:var(--orange);">En attente</small>
                </div>
                <div class="stat-icon" style="background:#fff3e0; color:var(--orange);"><i class="fas fa-users"></i></div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>Articles</h3>
                    <p class="number"><?= $totalPosts ?? 0 ?></p>
                    <small>Publiés</small>
                </div>
                <div class="stat-icon" style="background:#e3f2fd; color:var(--blue);"><i class="fas fa-newspaper"></i></div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>Interactions</h3>
                    <p class="number">1,240</p>
                    <small>Likes & Partages</small>
                </div>
                <div class="stat-icon" style="background:#ffebee; color:#e53935;"><i class="fas fa-heart"></i></div>
            </div>
        </div>

        <div class="dashboard-row">
            <div class="panel">
                <h3>Flux Financier (6 mois)</h3>
                <canvas id="financeChart"></canvas>
            </div>
            <div class="panel">
                <h3>Derniers Commentaires</h3>
                <ul class="quick-list">
                    <?php 
                    // On récupère les 3 derniers commentaires de la session
                    $lastComments = isset($_SESSION['comments']) ? array_slice($_SESSION['comments'], 0, 3) : [];
                    if(empty($lastComments)): ?>
                        <li style="color:#999;">Aucun commentaire récent.</li>
                    <?php else: foreach($lastComments as $c): ?>
                        <li>
                            <div>
                                <strong><?= htmlspecialchars($c['author']) ?></strong><br>
                                <small style="color:#777;"><?= substr(htmlspecialchars($c['text']), 0, 30) ?>...</small>
                            </div>
                            <span style="font-size:0.8rem; color:#aaa;">Nouveau</span>
                        </li>
                    <?php endforeach; endif; ?>
                </ul>
                <div style="margin-top:20px; text-align:center;">
                    <a href="/association-everlasting/public/index.php/admin/comments" style="color:var(--blue); text-decoration:none; font-weight:bold;">Voir tout</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Graphique simple
        const ctx = document.getElementById('financeChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                datasets: [{
                    label: 'Dons (€)',
                    data: [1200, 1900, 3000, 2500, 3200, 4500],
                    borderColor: '#1e3c72',
                    backgroundColor: 'rgba(30, 60, 114, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            }
        });
    </script>
</body>
</html>