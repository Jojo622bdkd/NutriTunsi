<main class="container recipe-page" style="padding:2.5rem 1rem;">
<?php if (!$recipe): ?>
    <div class="card recipe-panel"><p data-i18n="recipe_missing">Recette introuvable.</p><a href="index.php" class="btn btn-primary" data-i18n="recipe_back">Retour</a></div>
<?php else: ?>
    <div class="card recipe-panel">
        <div class="recipe-detail-heading">
            <div>
                <span class="badge"><?php echo htmlspecialchars($recipe['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                <h1><?php echo htmlspecialchars($recipe['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h1>
                <p><span data-i18n="recipe_by">Par</span> <strong><?php echo htmlspecialchars($recipe['author_name'], ENT_QUOTES, 'UTF-8'); ?></strong> • ⭐ <?php echo htmlspecialchars((string)$recipe['rating']); ?> (<?php echo (int)$recipe['reviews_count']; ?>)</p>
            </div>
            <button class="btn btn-outline" onclick="toggleFav(<?php echo (int)$recipe['id']; ?>)">❤️ <span data-i18n="recipe_favorite">Favori</span></button>
        </div>
        <p class="recipe-description"><?php echo htmlspecialchars($recipe['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
        <?php if (!empty($recipe['allergens'])): ?>
            <p class="recipe-allergens"><strong data-i18n="recipe_allergens">Allergènes :</strong> <?php echo htmlspecialchars(implode(', ', array_column($recipe['allergens'], 'name'))); ?></p>
        <?php endif; ?>
        <div class="recipe-detail-columns">
            <section>
                <h3 data-i18n="recipe_ingredients">Ingrédients</h3>
                <ul>
                    <?php foreach ($recipe['ingredients'] as $ing): ?>
                        <li><?php echo htmlspecialchars($ing['amount'] . ' ' . $ing['unit'] . ' — ' . $ing['name'], ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
            <section>
                <h3 data-i18n="recipe_preparation">Préparation</h3>
                <ol>
                    <?php foreach ($recipe['instructions'] as $step): ?>
                        <li><?php echo htmlspecialchars($step, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        </div>
        <hr>
        <h3 data-i18n="recipe_reviews">Avis et commentaires</h3>
        <form id="review-form" class="recipe-review-form">
            <input type="hidden" name="recipe_id" value="<?php echo (int)$recipe['id']; ?>">
            <input type="text" name="reviewer_name" class="form-control" data-i18n-placeholder="recipe_your_name" placeholder="Votre nom" required maxlength="120">
            <select name="rating" class="form-control" aria-label="Rating" data-i18n-aria-label="recipe_rating_label"><option value="5" data-i18n="recipe_rating_5">5 étoiles</option><option value="4" data-i18n="recipe_rating_4">4 étoiles</option><option value="3" data-i18n="recipe_rating_3">3 étoiles</option><option value="2" data-i18n="recipe_rating_2">2 étoiles</option><option value="1" data-i18n="recipe_rating_1">1 étoile</option></select>
            <textarea name="comment" class="form-control" data-i18n-placeholder="recipe_your_review" placeholder="Votre avis..." required maxlength="2000"></textarea>
            <button class="btn btn-primary" type="submit" data-i18n="recipe_publish_review">Publier l'avis</button>
        </form>
        <?php if (empty($recipe['reviews'])): ?><p data-i18n="recipe_no_reviews">Aucun avis pour le moment.</p><?php endif; ?>
        <?php foreach ($recipe['reviews'] as $rev): ?>
            <div class="recipe-review">
                <strong><?php echo htmlspecialchars($rev['reviewer_name'], ENT_QUOTES, 'UTF-8'); ?></strong> — ⭐ <?php echo (int)$rev['rating']; ?>/5
                <p><?php echo htmlspecialchars($rev['comment'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</main>
<script>
async function toggleFav(id) {
    const res = await ApiClient.post('index.php?api=favorite', { recipe_id: id });
    NutriTunsi.showToast(res.message || I18nService.t('common_server_error'), res.success ? 'success' : 'error');
}
document.getElementById('review-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await ApiClient.post('index.php?api=review', Object.fromEntries(new FormData(e.target)));
    if (res.success) location.reload();
    else NutriTunsi.showToast(res.message || I18nService.t('common_server_error'), 'error');
});
</script>
