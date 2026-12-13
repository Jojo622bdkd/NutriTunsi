<?php $pageTitle = 'Accueil Comptes'; ?>
<main class="page-shell">
    <section class="hero-section container">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> Votre espace NutriTunsi</span>
            <h1>Une expérience simple pour <span>gérer votre compte.</span></h1>
            <p>Retrouvez vos informations personnelles, vos préférences et vos notifications dans un espace sécurisé, clair et facile à utiliser.</p>
            <div class="hero-actions">
                <?php if (empty($user)): ?>
                    <a href="index.php?page=register" class="btn btn-primary">Créer mon compte <i data-lucide="arrow-up-right"></i></a>
                    <a href="index.php?page=login" class="btn btn-soft">Se connecter</a>
                <?php else: ?>
                    <a href="index.php?page=profile" class="btn btn-primary">Accéder à mon profil <i data-lucide="arrow-up-right"></i></a>
                <?php endif; ?>
            </div>
            <div class="hero-trust"><i data-lucide="shield-check"></i><span>Un espace personnel protégé et multilingue</span></div>
        </div>
        <div class="hero-visual" aria-label="Illustration de l'espace personnel">
            <div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div>
            <div class="visual-leaf"><i data-lucide="sprout"></i></div>
            <div class="floating-note note-top"><span class="note-icon"><i data-lucide="user-round-check"></i></span><span><strong>Profil personnel</strong><small>Vos informations réunies</small></span></div>
            <div class="floating-note note-bottom"><span class="note-icon note-icon-light"><i data-lucide="bell-ring"></i></span><span><strong>Notifications</strong><small>Restez informé</small></span></div>
        </div>
    </section>
    <section class="features-section container">
        <div class="section-heading"><span class="eyebrow">Tout au même endroit</span><h2>Votre espace, en toute simplicité</h2><p>Les outils essentiels pour garder le contrôle de votre compte.</p></div>
        <div class="feature-grid">
            <article class="feature-card"><span class="feature-icon"><i data-lucide="user-round"></i></span><h3>Profil personnalisé</h3><p>Mettez à jour vos informations et vos préférences à tout moment.</p></article>
            <article class="feature-card"><span class="feature-icon feature-icon-olive"><i data-lucide="languages"></i></span><h3>Trois langues</h3><p>Utilisez l'interface en français, en anglais ou en arabe.</p></article>
            <article class="feature-card"><span class="feature-icon feature-icon-amber"><i data-lucide="bell"></i></span><h3>Notifications utiles</h3><p>Consultez les informations et alertes liées à votre compte.</p></article>
        </div>
    </section>
</main>
