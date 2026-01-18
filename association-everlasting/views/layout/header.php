<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin' ?> | Everlasting Impact</title>
    <link rel="stylesheet" href="/assets/css/variables.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 280px; }
        body { display: flex; min-height: 100vh; background-color: var(--bg-body); font-family: 'Inter', sans-serif; margin: 0; }
        
        /* Sidebar - Inspirée de ta maquette bleue */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--color-secondary) 0%, var(--color-primary) 100%);
            color: white;
            position: fixed;
            height: 100vh;
            padding: 1.5rem;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar-logo { text-align: center; padding-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 2rem; }
        .sidebar-logo img { width: 80px; }
        
        .nav-link {
            display: flex; align-items: center; gap: 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none; padding: 12px 15px;
            border-radius: var(--radius-md); margin-bottom: 5px;
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.15); color: white; transform: translateX(5px); }

        /* Content Area */
        .main-wrapper { margin-left: var(--sidebar-width); flex: 1; display: flex; flex-direction: column; }
        .topbar { background: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .content-body { padding: 2rem; }
        
        /* Cards Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; }
        .card-stat { background: white; padding: 1.5rem; border-radius: 15px; box-shadow: var(--shadow-card); border-left: 5px solid var(--color-primary); }
        .card-stat h4 { margin: 0; color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase; }
        .card-stat .value { font-size: 1.8rem; font-weight: 800; margin: 10px 0; color: var(--color-secondary); }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-logo">
        <h2 style="font-size: 1.2rem; letter-spacing: 1px;">EVERLASTING<br>IMPACT</h2>
    </div>
    <div class="nav-list">
        <a href="/admin" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="/admin/posts" class="nav-link"><i class="fas fa-pen-nib"></i> Blog / Actualités</a>
        <a href="/admin/donations" class="nav-link"><i class="fas fa-hand-holding-usd"></i> Dons & Finances</a>
        <a href="/admin/activities" class="nav-link"><i class="fas fa-calendar-check"></i> Activités</a>
        <a href="/admin/volunteers" class="nav-link"><i class="fas fa-users-cog"></i> Volontaires</a>
        <a href="/admin/logout" class="nav-link" style="margin-top: 50px; color: #ff9999;"><i class="fas fa-power-off"></i> Déconnexion</a>
    </div>
</nav>

<div class="main-wrapper">
    <header class="topbar">
        <div class="search"><strong>Administration</strong></div>
        <div class="user-profile">
            <span>Bienvenue, <strong><?= $_SESSION['user_name'] ?></strong></span>
            <i class="fas fa-user-circle" style="font-size: 1.5rem; margin-left: 10px; vertical-align: middle;"></i>
        </div>
    </header>
    <div class="content-body">