<main class="container recipe-page" style="padding:2.5rem 1rem;">
    <div class="recipe-page-heading">
        <h1 data-i18n="recipe_page_home">Recettes du terroir tunisien</h1>
        <form method="GET" action="index.php" class="recipe-search-form">
            <input type="hidden" name="page" value="home">
            <input type="text" name="q" class="form-control" data-i18n-placeholder="recipe_search_placeholder" placeholder="Rechercher une recette..." value="<?php echo htmlspecialchars($q ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <select name="cat" class="form-control" aria-label="Categories" data-i18n-aria-label="recipe_categories">
                <option value="0" data-i18n="recipe_all_categories">Toutes les catégories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?php echo (int)$c['id']; ?>" <?php echo ($cat ?? 0) === (int)$c['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit" data-i18n="recipe_filter">Filtrer</button>
        </form>
    </div>
    <?php if (empty($recipes)): ?>
        <p class="recipe-empty-state" data-i18n="recipe_empty">Aucune recette trouvée.</p>
    <?php else: ?>
    <div class="recipe-grid">
        <?php foreach ($recipes as $r): ?>
        <article class="card recipe-card">
            <img src="<?php echo htmlspecialchars($r['image_url'] ?: 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&fit=crop&w=800&q=80', ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy">
            <div class="recipe-card-body">
                <span class="badge"><?php echo htmlspecialchars($r['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                <h3><?php echo htmlspecialchars($r['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars($r['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="recipe-card-meta">
                    <span>⭐ <?php echo htmlspecialchars((string)$r['rating']); ?> • <?php echo (int)$r['prep_time_min'] + (int)$r['cook_time_min']; ?> <span data-i18n="recipe_min">min</span></span>
                    <a href="index.php?page=detail&amp;id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-primary" data-i18n="recipe_view">Voir</a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>
