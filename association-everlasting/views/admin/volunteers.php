<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Volontaires | Everlasting Admin</title>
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
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { margin: 0; color: var(--blue); font-size: 1.8rem; }

        /* TABLEAU */
        .panel { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8f9fa; }
        th { text-align: left; padding: 15px 20px; color: #666; font-size: 0.9rem; text-transform: uppercase; }
        td { padding: 15px 20px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:hover { background: #fafafa; }

        .role-badge { background: #e3f2fd; color: var(--blue); padding: 4px 10px; border-radius: 4px; font-size: 0.85rem; font-weight: bold; }
        .action-btn { color: #999; margin-left: 10px; transition: 0.2s; }
        .action-btn:hover { color: var(--blue); }
        .action-btn.delete:hover { color: #e74c3c; }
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
            <a href="/association-everlasting/public/index.php/admin/comments" class="nav-item">Avis</a>
            <a href="/association-everlasting/public/index.php/admin/volunteers" class="nav-item active">Volontaires</a>
        </nav>
        <a href="/association-everlasting/public/index.php/admin/login" style="color:rgba(255,255,255,0.7);"><i class="fas fa-power-off"></i></a>
    </div>

    <div class="container">
        <div class="page-header">
            <div>
                <h1>Gestion des Volontaires</h1>
                <p style="color:#666; margin-top:5px;">Personnes ayant proposé leur aide.</p>
            </div>
            <button style="background:var(--blue); color:white; border:none; padding:10px 20px; border-radius:30px; cursor:pointer;">
                <i class="fas fa-download"></i> Exporter la liste
            </button>
        </div>

        <div class="panel">
            <table>
                <thead>
                    <tr>
                        <th>Nom & Prénom</th>
                        <th>Email</th>
                        <th>Compétence / Rôle</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($volunteers)): foreach($volunteers as $v): ?>
                    <tr>
                        <td><strong><?= $v['name'] ?></strong></td>
                        <td><a href="mailto:<?= $v['email'] ?>" style="color:#666; text-decoration:none;"><?= $v['email'] ?></a></td>
                        <td><span class="role-badge"><?= $v['role'] ?></span></td>
                        <td>
                            <?php if($v['status'] == 'Actif'): ?>
                                <span style="color:var(--green); font-weight:bold;"><i class="fas fa-check-circle"></i> Actif</span>
                            <?php else: ?>
                                <span style="color:#f39c12; font-weight:bold;"><i class="fas fa-clock"></i> En attente</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:right">
                            <a href="#" class="action-btn" title="Contacter"><i class="fas fa-envelope"></i></a>
                            <a href="#" class="action-btn delete" title="Supprimer"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>