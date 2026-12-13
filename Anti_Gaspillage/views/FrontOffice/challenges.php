<?php $pageTitle = 'Défis Éco'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <h1 data-i18n="ag_challenges_heading">Défis Zéro Gaspillage</h1>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem;margin-top:1.5rem;">
        <?php foreach ($challenges as $c): ?>
        <div class="card" style="padding:1.25rem;">
            <span class="badge" style="background:#e8f5e9;color:#174C35;padding:0.2rem 0.6rem;border-radius:999px;">+<?php echo (int)$c['points']; ?> <span data-i18n="ag_points">pts</span></span>
            <h3 style="margin:0.5rem 0;" data-i18n-fr="<?php echo htmlspecialchars($c['title_fr']); ?>" data-i18n-en="<?php echo htmlspecialchars($c['title_en'] ?? ''); ?>" data-i18n-ar="<?php echo htmlspecialchars($c['title_ar'] ?? ''); ?>"><?php echo htmlspecialchars($c['title_fr']); ?></h3>
            <p style="font-size:0.9rem;color:#52606d;" data-i18n-fr="<?php echo htmlspecialchars($c['description_fr']); ?>" data-i18n-en="<?php echo htmlspecialchars($c['description_en'] ?? ''); ?>" data-i18n-ar="<?php echo htmlspecialchars($c['description_ar'] ?? ''); ?>"><?php echo htmlspecialchars($c['description_fr']); ?></p>
            <div style="margin-top:0.75rem;font-size:0.85rem;font-weight:600;color:#23834F;">
                <span data-i18n="ag_progress">Progression :</span> <?php echo (int)($c['progress_percent'] ?? 0); ?>%
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>
