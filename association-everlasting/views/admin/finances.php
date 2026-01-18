<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Finances | Everlasting Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --blue: #1e3c72; --light-blue: #2a5298; --bg: #f4f7fa; --white: #fff; --text: #333; --green: #2ecc71; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); }

        /* HEADER PRO */
        .top-nav { background: linear-gradient(135deg, var(--blue), var(--light-blue)); padding: 0 40px; height: 70px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(30,60,114,0.2); position: sticky; top: 0; z-index: 100; }
        .logo { color: white; font-weight: bold; font-size: 1.2rem; display: flex; align-items: center; gap: 10px; }
        .logo img { height: 35px; background: white; border-radius: 50%; padding: 2px; }
        
        .nav-links { display: flex; gap: 5px; height: 100%; }
        .nav-item { color: rgba(255,255,255,0.8); text-decoration: none; padding: 0 20px; display: flex; align-items: center; gap: 8px; transition: 0.3s; font-size: 0.95rem; border-bottom: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; border-bottom-color: #4facfe; }

        /* CONTENU */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .welcome-banner { margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .welcome-banner h1 { margin: 0; color: var(--blue); font-size: 1.8rem; }

        /* STATS CARDS */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .stat-info h3 { margin: 0; color: #888; font-size: 0.9rem; text-transform: uppercase; }
        .stat-info .number { font-size: 1.8rem; font-weight: bold; color: var(--blue); margin: 5px 0 0; }
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }

        /* TABLEAU */
        .panel { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8f9fa; }
        th { text-align: left; padding: 15px 20px; color: #666; font-size: 0.9rem; text-transform: uppercase; }
        td { padding: 15px 20px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:hover { background: #fafafa; }
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .badge-success { background: #e8f5e9; color: #2e7d32; }
        .badge-pending { background: #fff3e0; color: #ef6c00; }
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
            <a href="/association-everlasting/public/index.php/admin/finances" class="nav-item active">Finances</a>
            <a href="/association-everlasting/public/index.php/admin/comments" class="nav-item">Avis</a>
        </nav>
        <a href="/association-everlasting/public/index.php/admin/login" style="color:rgba(255,255,255,0.7);"><i class="fas fa-power-off"></i></a>
    </div>

    <div class="container">
        <div class="welcome-banner">
            <div>
                <h1>Suivi Financier</h1>
                <p style="color:#666; margin-top:5px;">Historique des dons et transactions.</p>
            </div>
            <button style="background:var(--green); color:white; border:none; padding:10px 20px; border-radius:30px; cursor:pointer; font-weight:bold;">
                <i class="fas fa-file-export"></i> Exporter CSV
            </button>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Solde Total</h3>
                    <p class="number">14 250 €</p>
                </div>
                <div class="stat-icon" style="background:#e8f5e9; color:var(--green);"><i class="fas fa-wallet"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Objectif 2026</h3>
                    <p class="number">50 000 €</p>
                </div>
                <div class="stat-icon" style="background:#e3f2fd; color:var(--blue);"><i class="fas fa-bullseye"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Donateurs</h3>
                    <p class="number">245</p>
                </div>
                <div class="stat-icon" style="background:#fff3e0; color:#f39c12;"><i class="fas fa-users"></i></div>
            </div>
        </div>

        <div class="panel">
            <table>
                <thead>
                    <tr>
                        <th>ID Transaction</th>
                        <th>Donateur</th>
                        <th>Montant</th>
                        <th>Date</th>
                        <th>Moyen</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($transactions)): foreach($transactions as $t): ?>
                    <tr>
                        <td style="font-family:monospace; color:#888;"><?= $t['id'] ?></td>
                        <td><strong><?= $t['donor'] ?></strong></td>
                        <td style="color:var(--green); font-weight:bold;">+<?= $t['amount'] ?> €</td>
                        <td><?= $t['date'] ?></td>
                        <td><i class="fab fa-cc-visa"></i> Carte</td>
                        <td>
                            <?php if($t['status'] === 'Validé'): ?>
                                <span class="badge badge-success">Validé</span>
                            <?php else: ?>
                                <span class="badge badge-pending">En attente</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                    <?php if(empty($transactions)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px; color:#999;">Aucune transaction récente.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
