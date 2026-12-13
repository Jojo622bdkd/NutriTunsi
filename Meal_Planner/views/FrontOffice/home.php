<main class="container module-page planner-page">
    <h1 data-i18n="planner_week_title">Mon planning hebdomadaire</h1>
    <div class="planner-layout">
        <section class="card planner-panel">
            <h2 data-i18n="planner_add_meal">Ajouter un repas</h2>
            <form id="meal-form" class="module-form">
                <input type="hidden" name="meal_plan_id" value="<?php echo (int)($plan['id'] ?? 0); ?>">
                <label><span data-i18n="planner_day">Jour de la semaine</span>
                    <select name="day_of_week" class="form-control" required>
                        <?php foreach (['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day): ?>
                        <option value="<?php echo $day; ?>" data-i18n="planner_day_<?php echo $day; ?>"><?php echo ucfirst($day); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label><span data-i18n="planner_slot">Type de repas</span>
                    <select name="meal_slot" class="form-control" required>
                        <?php foreach (['breakfast','lunch','dinner','snack'] as $slot): ?>
                        <option value="<?php echo $slot; ?>" data-i18n="planner_slot_<?php echo $slot; ?>"><?php echo ucfirst($slot); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label><span data-i18n="planner_meal_name">Nom du plat</span>
                    <input type="text" name="custom_meal_title" class="form-control" data-i18n-placeholder="planner_meal_name" placeholder="Nom du plat" required maxlength="150">
                </label>
                <label><span data-i18n="planner_calories">Calories (kcal)</span>
                    <input type="number" name="calories" class="form-control" value="420" min="0" max="10000">
                </label>
                <label><span data-i18n="planner_notes">Notes</span>
                    <input type="text" name="notes" class="form-control" data-i18n-placeholder="planner_notes" placeholder="Notes" maxlength="1000">
                </label>
                <button class="btn btn-primary" type="submit" data-i18n="planner_add">Ajouter</button>
            </form>
        </section>
        <section class="card planner-panel">
            <h2 data-i18n="planner_scheduled">Repas planifiés</h2>
            <?php if (empty($items)): ?>
                <p class="module-empty" data-i18n="planner_empty">Aucun repas planifié pour le moment.</p>
            <?php else: ?>
            <div class="planner-items">
                <?php foreach ($items as $item): ?>
                <article class="planner-item">
                    <div class="planner-item-content">
                        <strong>
                            <span data-i18n="planner_day_<?php echo htmlspecialchars($item['day_of_week'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(ucfirst($item['day_of_week']), ENT_QUOTES, 'UTF-8'); ?></span>
                            <span aria-hidden="true">•</span>
                            <span data-i18n="planner_slot_<?php echo htmlspecialchars($item['meal_slot'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(ucfirst($item['meal_slot']), ENT_QUOTES, 'UTF-8'); ?></span>
                        </strong>
                        <div><?php echo htmlspecialchars($item['custom_meal_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                        <small><?php echo (int)$item['calories']; ?> kcal<?php if (!empty($item['notes'])): ?> • <?php echo htmlspecialchars($item['notes'], ENT_QUOTES, 'UTF-8'); ?><?php endif; ?></small>
                    </div>
                    <button class="btn btn-sm btn-outline" type="button" onclick="delMeal(<?php echo (int)$item['id']; ?>)" data-i18n="planner_remove">Retirer</button>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<script>
document.getElementById('meal-form')?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const response = await ApiClient.post('index.php?api=add-meal', Object.fromEntries(new FormData(event.target)));
    if (response.success) location.reload();
    else NutriTunsi.showToast(response.message || I18nService.t('planner_api_invalid'), 'error');
});
async function delMeal(id) {
    const response = await ApiClient.post('index.php?api=delete-meal', { id });
    if (response.success) location.reload();
    else NutriTunsi.showToast(response.message || I18nService.t('planner_api_invalid'), 'error');
}
</script>
