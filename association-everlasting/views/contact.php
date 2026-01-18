<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contactez-nous | Everlasting</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7fa; margin: 0; }
        .nav-back { padding: 20px; background: #1e3c72; }
        .nav-back a { color: white; text-decoration: none; font-weight: bold; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #1e3c72; color: white; border: none; padding: 15px 30px; width: 100%; border-radius: 5px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="nav-back">
        <a href="/association-everlasting/public/"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
    </div>
    <div class="container">
        <h1 style="color:#1e3c72; text-align:center;">Contactez-nous</h1>
        <p style="text-align:center; color:#666;">Une question ? Envie de devenir bénévole ? Écrivez-nous.</p>
        <form>
            <input type="text" placeholder="Votre Nom">
            <input type="email" placeholder="Votre Email">
            <input type="text" placeholder="Sujet (ex: Devenir bénévole)">
            <textarea rows="5" placeholder="Votre message..."></textarea>
            <button type="button" onclick="alert('Message envoyé ! (Simulation)')">Envoyer le message</button>
        </form>
        <div style="margin-top:30px; text-align:center;">
            <p>Ou par téléphone : <strong>+237 6 00 00 00 00</strong></p>
            <p>Email : <strong>contact@everlasting.org</strong></p>
        </div>
    </div>
</body>
</html>