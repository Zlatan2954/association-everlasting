<?php include 'layouts/header.php'; ?> <div class="container" style="max-width: 600px; margin: 50px auto; padding: 20px;">
    <div class="card" style="background: white; padding: 30px; border-radius: 15px; box-shadow: var(--shadow-card);">
        <h2 style="text-align: center; color: var(--color-secondary);">Faire un impact</h2>
        <p style="text-align: center; color: var(--text-muted);">Chaque euro finance nos projets sur le terrain.</p>

        <form action="/don/process" method="POST" style="margin-top: 25px;">
            <div class="form-group" style="margin-bottom: 15px;">
                <label>Nom complet ou Organisme</label>
                <input type="text" name="donor_name" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            
            <div class="form-group" style="margin-bottom: 15px;">
                <label>Email de contact</label>
                <input type="email" name="donor_email" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label>Montant du don (€)</label>
                <div style="display: flex; gap: 10px; margin-top: 5px;">
                    <button type="button" onclick="setAmount(10)" class="btn-amount">10€</button>
                    <button type="button" onclick="setAmount(50)" class="btn-amount">50€</button>
                    <button type="button" onclick="setAmount(100)" class="btn-amount">100€</button>
                    <input type="number" id="custom_amount" name="amount" placeholder="Autre" style="width: 100px; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                </div>
            </div>

            <button type="submit" class="btn-cta" style="width: 100%; border: none; cursor: pointer; margin-top: 20px;">
                Confirmer mon don
            </button>
        </form>
    </div>
</div>

<script>
function setAmount(val) {
    document.getElementById('custom_amount').value = val;
}
</script>