<main class="container recipe-page" style="padding:2.5rem 1rem;">
    <h1 data-i18n="recipe_page_favorites">Mes recettes favorites</h1>
    <div class="recipe-grid">
        <?php if (empty($recipes)): ?>
            <p class="recipe-empty-state" data-i18n="recipe_no_favorites">Aucun favori enregistré.</p>
        <?php else: foreach ($recipes as $r): ?>
            <article class="card recipe-card recipe-favorite-card">
                <h3><?php echo htmlspecialchars($r['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars($r['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <a href="index.php?page=detail&amp;id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-primary" data-i18n="recipe_open">Ouvrir</a>
            </article>
        <?php endforeach; endif; ?>
    </div>
</main>
