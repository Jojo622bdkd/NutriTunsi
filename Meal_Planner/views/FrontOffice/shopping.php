<main class="container module-page planner-page">
    <div class="module-heading">
        <div>
            <h1 data-i18n="planner_shopping_title">Liste de courses</h1>
            <p data-i18n="planner_shopping_intro">Ajoutez vos articles ou générez une liste depuis votre planning.</p>
        </div>
        <button class="btn btn-fresh" type="button" onclick="genShopping()" data-i18n="planner_generate">Générer depuis le planning</button>
    </div>
    <section class="card planner-panel">
        <form id="shop-form" class="shopping-form">
            <label class="shopping-name"><span data-i18n="planner_new_item">Nouvel article...</span>
                <input type="text" name="item_name" class="form-control" data-i18n-placeholder="planner_new_item" placeholder="Nouvel article..." required maxlength="150">
            </label>
            <label><span data-i18n="planner_quantity">Quantité</span>
                <input type="number" step="0.1" min="0.1" name="quantity" class="form-control" value="1" required>
            </label>
            <label><span data-i18n="planner_unit">Unité</span>
                <input type="text" name="unit" class="form-control" value="kg" maxlength="20">
            </label>
            <button class="btn btn-primary" type="submit" data-i18n="planner_add_item">Ajouter l'article</button>
        </form>
        <?php if (empty($items)): ?>
            <p class="module-empty" data-i18n="planner_empty_shopping">Votre liste de courses est vide.</p>
        <?php else: ?>
        <ul class="shopping-items">
            <?php foreach ($items as $item): ?>
            <li class="shopping-item">
                <input type="checkbox" <?php echo $item['is_purchased'] ? 'checked' : ''; ?> aria-label="Article acheté" data-i18n-aria-label="planner_purchased" onchange="toggleShop(<?php echo (int)$item['id']; ?>)">
                <span class="<?php echo $item['is_purchased'] ? 'is-purchased' : ''; ?>">
                    <?php echo htmlspecialchars($item['item_name'] . ' (' . $item['quantity'] . ' ' . $item['unit'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                </span>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </section>
</main>
<script>
document.getElementById('shop-form')?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const response = await ApiClient.post('index.php?api=add-shopping', Object.fromEntries(new FormData(event.target)));
    if (response.success) location.reload();
    else NutriTunsi.showToast(response.message || I18nService.t('planner_api_invalid'), 'error');
});
async function toggleShop(id) {
    const response = await ApiClient.post('index.php?api=toggle-shopping', { id });
    if (response.success) location.reload();
    else NutriTunsi.showToast(response.message || I18nService.t('planner_api_invalid'), 'error');
}
async function genShopping() {
    const response = await ApiClient.post('index.php?api=generate-shopping', {});
    if (response.success) location.reload();
    else NutriTunsi.showToast(response.message || I18nService.t('planner_api_invalid'), 'error');
}
</script>
