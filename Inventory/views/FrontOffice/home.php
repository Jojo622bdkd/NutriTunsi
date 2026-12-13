<?php $pageTitle = 'Mon Frigo & Garde-Manger'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;">
        <div class="card" style="padding:1.5rem;">
            <h3>Ajouter un ingrédient</h3>
            <form id="inv-form" style="display:grid;gap:0.75rem;margin-top:1rem;">
                <input type="text" name="custom_name" class="form-control" placeholder="Nom (ex: Tomates fraîches)" required>
                <div style="display:flex;gap:0.5rem;">
                    <input type="number" step="0.01" name="quantity" class="form-control" value="250" required>
                    <select name="unit" class="form-control"><option value="g">g</option><option value="ml">ml</option><option value="piece">pièce</option></select>
                </div>
                <select name="category" class="form-control">
                    <option value="vegetables">Légumes</option><option value="cereals">Céréales</option><option value="legumes">Légumineuses</option><option value="eggs">Œufs</option><option value="fats">Huiles</option>
                </select>
                <input type="date" name="expiry_date" class="form-control">
                <button class="btn btn-primary" type="submit">Ajouter</button>
            </form>
        </div>
        <div class="card" style="padding:1.5rem;">
            <h3>Contenu de mon frigo</h3>
            <table style="width:100%;border-collapse:collapse;margin-top:1rem;">
                <thead><tr style="text-align:left;border-bottom:2px solid #e2e8f0;"><th>Ingrédient</th><th>Quantité</th><th>Expiration</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td><?php echo htmlspecialchars($it['custom_name']); ?></td>
                        <td><?php echo htmlspecialchars($it['quantity'] . ' ' . $it['unit']); ?></td>
                        <td><?php echo htmlspecialchars($it['expiry_date'] ?? '—'); ?></td>
                        <td><button class="btn btn-sm btn-outline" onclick="delItem(<?php echo (int)$it['id']; ?>)">Supprimer</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<script>
document.getElementById('inv-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await ApiClient.post('index.php?api=add', Object.fromEntries(new FormData(e.target)));
    if (res.success) location.reload();
    else NutriTunsi.showToast(res.message || 'Erreur', 'error');
});
async function delItem(id) {
    const res = await ApiClient.post('index.php?api=delete', { id });
    if (res.success) location.reload();
}
</script>
