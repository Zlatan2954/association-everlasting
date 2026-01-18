<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Faire un Don | Everlasting</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .donate-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 500px; width: 100%; text-align: center; }
        .amount-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin: 20px 0; }
        .amount-btn { border: 2px solid #eee; background: none; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .amount-btn:hover, .amount-btn.selected { border-color: #1e3c72; background: #e3f2fd; color: #1e3c72; }
        .btn-pay { background: #27ae60; color: white; width: 100%; padding: 15px; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="donate-card">
        <h1 style="color:#1e3c72">Soutenez notre cause ❤️</h1>
        <p>Votre don change des vies. Merci pour votre générosité.</p>
        
        <div class="amount-grid">
            <button class="amount-btn">10 €</button>
            <button class="amount-btn selected">50 €</button>
            <button class="amount-btn">100 €</button>
        </div>
        
        <input type="number" placeholder="Autre montant" style="width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ddd; border-radius: 5px;">
        
        <button class="btn-pay"><i class="fas fa-lock"></i> Faire un don sécurisé</button>
        <p style="margin-top: 20px;"><a href="/association-everlasting/public/" style="color:#666;">Retour à l'accueil</a></p>
    </div>
</body>
</html>