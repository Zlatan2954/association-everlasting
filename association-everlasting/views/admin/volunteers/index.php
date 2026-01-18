<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="top-bar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2>Gestion des Engagements</h2>
    <div style="color: var(--text-muted);"><?= count($volunteers) ?> Candidatures au total</div>
</div>

<div class="card" style="background: white; border-radius: 15px; padding: 1.5rem; box-shadow: var(--shadow-card);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 2px solid var(--bg-body); color: var(--text-muted); font-size: 0.9rem;">
                <th style="padding: 15px;">Volontaire</th>
                <th>Compétences / Disponibilité</th>
                <th>Statut</th>
                <th>Date d'inscription</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($volunteers as $vol): ?>
            <tr style="border-bottom: 1px solid var(--bg-body); transition: background 0.2s;" onmouseover="this.style.background='#fcfcfc'" onmouseout="this.style.background='transparent'">
                <td style="padding: 15px;">
                    <div style="font-weight: bold;"><?= htmlspecialchars($vol['full_name']) ?></div>
                    <div style="font-size: 0.85rem; color: var(--color-primary);"><?= htmlspecialchars($vol['email']) ?></div>
                    <div style="font-size: 0.8rem; color: #888;"><?= htmlspecialchars($vol['phone']) ?></div>
                </td>
                <td style="max-width: 300px;">
                    <div style="font-size: 0.9rem;"><?= htmlspecialchars($vol['skills']) ?></div>
                    <small style="color: var(--text-muted);">Dispo : <?= htmlspecialchars($vol['availability']) ?></small>
                </td>
                <td>
                    <?php
                        $badgeColors = [
                            'pending' => ['bg' => '#fff3cd', 'text' => '#856404', 'label' => 'En attente'],
                            'contacted' => ['bg' => '#cce5ff', 'text' => '#004085', 'label' => 'Contacté'],
                            'approved' => ['bg' => '#d4edda', 'text' => '#155724', 'label' => 'Validé'],
                            'rejected' => ['bg' => '#f8d7da', 'text' => '#721c24', 'label' => 'Refusé']
                        ];
                        $st = $badgeColors[$vol['status']];
                    ?>
                    <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; background: <?= $st['bg'] ?>; color: <?= $st['text'] ?>;">
                        <?= $st['label'] ?>
                    </span>
                </td>
                <td style="font-size: 0.9rem; color: var(--text-muted);">
                    <?= date('d/m/Y', strtotime($vol['created_at'])) ?>
                </td>
                <td style="text-align: right;">
                    <div style="position: relative; display: inline-block;">
                        <select onchange="updateVolunteerStatus(<?= $vol['id'] ?>, this.value)" style="padding: 5px; border-radius: 5px; border: 1px solid #ddd; font-size: 0.8rem; cursor: pointer;">
                            <option value="">Changer statut...</option>
                            <option value="contacted">Marquer comme Contacté</option>
                            <option value="approved">Valider le profil</option>
                            <option value="rejected">Refuser</option>
                        </select>
                        <a href="/admin/volunteers/delete?id=<?= $vol['id'] ?>" onclick="return confirm('Supprimer ce volontaire ?')" style="color: var(--danger); margin-left: 10px;">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function updateVolunteerStatus(id, newStatus) {
    if(!newStatus) return;
    window.location.href = `/admin/volunteers/update-status?id=${id}&status=${newStatus}`;
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>