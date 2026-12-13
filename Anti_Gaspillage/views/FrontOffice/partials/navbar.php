<header class="navbar">
    <div class="container navbar-inner">
        <a href="index.php" class="brand-logo">
            <div class="brand-icon-wrapper"><i data-lucide="leaf" style="width:22px;height:22px;"></i></div>
            <span><span data-i18n="brand_name">NutriTunsi</span><span class="dot">.</span></span>
        </a>
        <nav>
            <ul class="nav-links" id="nav-links">
                <li><a href="index.php?page=home" class="nav-link <?php echo $activePage === 'home' ? 'active' : ''; ?>" data-i18n="ag_nav_baskets">Paniers Anti-Gaspi</a></li>
            <li><a href="index.php?page=reservations" class="nav-link <?php echo $activePage === 'reservations' ? 'active' : ''; ?>" data-i18n="nav_reservations">Mes Réservations</a></li>
            <li><a href="index.php?page=challenges" class="nav-link <?php echo $activePage === 'challenges' ? 'active' : ''; ?>" data-i18n="nav_challenges">Défis Éco</a></li>
            </ul>
        </nav>
        <div class="nav-actions" style="display:flex;align-items:center;gap:0.6rem;">
            <div class="lang-switcher" style="display:flex;gap:0.25rem;">
                <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="fr" onclick="I18nService?.setLanguage('fr')">FR</button>
                <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="en" onclick="I18nService?.setLanguage('en')">EN</button>
                <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="ar" onclick="I18nService?.setLanguage('ar')">AR</button>
            </div>
            <button type="button" id="mobile-nav-toggle" class="action-btn" aria-label="Menu" data-i18n-aria-label="ag_menu"><i data-lucide="menu"></i></button>
        </div>
    </div>
</header>
