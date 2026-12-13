<main class="container recipe-page" style="padding:2.5rem 1rem;max-width:720px;">
    <div class="card recipe-panel">
        <h2 data-i18n="recipe_create_title">Ajouter une recette</h2>
        <form id="create-recipe-form" class="recipe-create-form">
            <input type="text" name="title_fr" class="form-control" data-i18n-placeholder="recipe_title_fr" placeholder="Titre (FR)" maxlength="255">
            <input type="text" name="title_en" class="form-control" data-i18n-placeholder="recipe_title_en" placeholder="Titre (EN)" maxlength="255">
            <input type="text" name="title_ar" class="form-control" data-i18n-placeholder="recipe_title_ar" placeholder="Titre (AR)" dir="auto" maxlength="255">
            <input type="text" name="author_name" class="form-control" data-i18n-placeholder="recipe_author" placeholder="Nom du chef / auteur" required maxlength="120">
            <select name="category_id" class="form-control" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="description_fr" class="form-control" data-i18n-placeholder="recipe_description_fr" placeholder="Description (FR)"></textarea>
            <textarea name="description_en" class="form-control" data-i18n-placeholder="recipe_description_en" placeholder="Description (EN)"></textarea>
            <textarea name="description_ar" class="form-control" data-i18n-placeholder="recipe_description_ar" placeholder="الوصف (AR)" dir="auto"></textarea>
            <textarea name="instructions_fr" class="form-control" data-i18n-placeholder="recipe_instructions_fr" placeholder="Étapes de préparation (FR)"></textarea>
            <textarea name="instructions_en" class="form-control" data-i18n-placeholder="recipe_instructions_en" placeholder="Preparation steps (EN)"></textarea>
            <textarea name="instructions_ar" class="form-control" data-i18n-placeholder="recipe_instructions_ar" placeholder="خطوات التحضير (AR)" dir="auto"></textarea>
            <button class="btn btn-primary" type="submit" data-i18n="recipe_save">Enregistrer la recette</button>
        </form>
    </div>
</main>
<script>
document.getElementById('create-recipe-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const groups = [['title_fr','title_en','title_ar'], ['description_fr','description_en','description_ar'], ['instructions_fr','instructions_en','instructions_ar']];
    const complete = groups.every(names => names.some(name => String(form.elements[name]?.value || '').trim()));
    if (!complete) {
        NutriTunsi.showToast(I18nService.t('recipe_required_groups'), 'error');
        return;
    }
    const res = await ApiClient.post('index.php?api=create', Object.fromEntries(new FormData(form)));
    if (res.success) window.location.href = 'index.php?page=detail&id=' + encodeURIComponent(res.data.id);
    else NutriTunsi.showToast(res.message || I18nService.t('recipe_invalid'), 'error');
});
</script>
