<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card" style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: var(--shadow-card); max-width: 900px; margin: 0 auto;">
    <h2 style="margin-bottom: 2rem; color: var(--color-secondary);">Rédiger un nouvel impact</h2>

    <form action="/admin/posts/store" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Titre de l'article</label>
                <input type="text" name="title" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div class="form-group">
                <label>Catégorie</label>
                <select name="category_id" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    <option value="1">Humanitaire</option>
                    <option value="2">Éducation</option>
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <label>Image de couverture (Premium Only)</label>
            <input type="file" name="featured_image" accept="image/*" style="width: 100%; padding: 10px; background: #f8f9fa; border: 2px dashed #ccc; border-radius: 8px;">
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <label>Contenu de l'article</label>
            <textarea name="content" rows="10" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"></textarea>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn-login" style="flex: 2;">Publier maintenant</button>
            <a href="/admin/posts" style="flex: 1; text-align: center; text-decoration: none; padding: 12px; color: var(--text-muted); border: 1px solid #ddd; border-radius: 50px;">Annuler</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>