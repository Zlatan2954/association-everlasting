<div class="container" style="max-width: 800px; margin: 50px auto; padding: 20px; background: #f4f7f6; border-radius: 15px;">
    <h2 style="color: var(--color-primary);">Devenir Volontaire</h2>
    <p>Rejoignez nos missions et donnez de votre temps pour une cause juste.</p>

    <form action="/volunteer/register" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
        <input type="text" name="full_name" placeholder="Nom complet" required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
        <input type="email" name="email" placeholder="Email" required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
        <input type="text" name="phone" placeholder="Téléphone" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
        <input type="text" name="availability" placeholder="Disponibilités (ex: Week-ends)" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
        
        <textarea name="skills" placeholder="Vos compétences (Logistique, Médical, Enseignement...)" style="grid-column: span 2; padding: 12px; border-radius: 8px; border: 1px solid #ddd; height: 100px;"></textarea>
        
        <button type="submit" class="btn-cta" style="grid-column: span 2; border: none; cursor: pointer;">Envoyer ma candidature</button>
    </form>
</div>