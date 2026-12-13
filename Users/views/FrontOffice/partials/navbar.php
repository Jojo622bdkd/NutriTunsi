<?php
$isLoggedIn = !empty($user);
$isAdmin = $isLoggedIn && (($user['role_name'] ?? '') === 'admin');
?>
<header class="navbar">
    <div class="container navbar-inner">
        <a href="index.php?page=home" class="brand-logo" aria-label="NutriTunsi - Accueil">
            <span class="brand-icon-wrapper"><i data-lucide="leaf"></i></span>
            <span class="brand-wordmark"><span data-i18n="brand_name">NutriTunsi</span><span class="dot">.</span></span>
        </a>
        <nav class="primary-nav" aria-label="Navigation principale">
            <ul class="nav-links" id="nav-links">
                <li><a href="index.php?page=home" class="nav-link <?php echo $activePage === 'home' ? 'active' : ''; ?>" data-i18n="nav_home">Accueil</a></li>
                <?php if (!$isLoggedIn): ?>
                    <li><a href="index.php?page=login" class="nav-link <?php echo $activePage === 'login' ? 'active' : ''; ?>" data-i18n="nav_login">Connexion</a></li>
                    <li><a href="index.php?page=register" class="nav-link <?php echo $activePage === 'register' ? 'active' : ''; ?>" data-i18n="nav_register">Inscription</a></li>
                <?php else: ?>
                    <li><a href="index.php?page=profile" class="nav-link <?php echo $activePage === 'profile' ? 'active' : ''; ?>" data-i18n="nav_dashboard">Mon profil</a></li>
                    <?php if ($isAdmin): ?>
                        <li><a href="index.php?page=admin" class="nav-link <?php echo $activePage === 'admin' ? 'active' : ''; ?>" data-i18n="nav_admin">Administration</a></li>
                    <?php endif; ?>
                    <li><button type="button" id="nav-logout" class="nav-link nav-link-button">Déconnexion</button></li>
                <?php endif; ?>
            </ul>
        </nav>
        <div class="nav-actions">
            <div class="lang-switcher" aria-label="Choisir la langue">
                <button type="button" class="lang-btn" data-lang="fr" aria-label="Français" onclick="I18nService?.setLanguage('fr')">FR</button>
                <button type="button" class="lang-btn" data-lang="en" aria-label="English" onclick="I18nService?.setLanguage('en')">EN</button>
                <button type="button" class="lang-btn" data-lang="ar" aria-label="العربية" onclick="I18nService?.setLanguage('ar')">AR</button>
            </div>
            <button type="button" id="mobile-nav-toggle" class="action-btn mobile-nav-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-links"><i data-lucide="menu"></i></button>
        </div>
    </div>
</header>
