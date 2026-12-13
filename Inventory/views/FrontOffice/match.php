<?php $pageTitle = 'Idées Recettes du Frigo'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <h1>Idées de Recettes selon votre Frigo</h1>
    <p style="color:#52606d;margin-bottom:1.5rem;">Calculé localement sur `inventory_db` (`pantry_recipe_ideas`) sans appeler d'autres applications.</p>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem;">
        <?php foreach ($ideas as $idea): ?>
        <div class="card" style="padding:1.25rem;">
            <span class="badge" style="background:#e8f5e9;color:#174C35;padding:0.25rem 0.6rem;border-radius:999px;"><?php echo (int)$idea['match_percent']; ?>% compatible</span>
            <h3 style="margin:0.6rem 0;"><?php echo htmlspecialchars($idea['title_fr']); ?></h3>
            <p style="font-size:0.9rem;color:#52606d;"><?php echo (int)$idea['prep_time_min']; ?> min • <?php echo (int)$idea['calories_per_serving']; ?> kcal</p>
        </div>
        <?php endforeach; ?>
    </div>
</main>
