<header class="navbar">
    <div class="container navbar-inner">
        <a href="index.php" class="brand-logo">
            <div class="brand-icon-wrapper"><i data-lucide="leaf" style="width:22px;height:22px;"></i></div>
            <span><span data-i18n="brand_name">NutriTunsi</span><span class="dot">.</span></span>
        </a>
        <nav>
            <ul class="nav-links" id="nav-links">
                <li><a href="index.php?page=home" class="nav-link <?php echo $activePage === 'home' ? 'active' : ''; ?>" data-i18n="nav_planner">Planning Semaine</a></li>
            <li><a href="index.php?page=shopping" class="nav-link <?php echo $activePage === 'shopping' ? 'active' : ''; ?>" data-i18n="nav_shopping">Liste de Courses</a></li>
            </ul>
        </nav>
        <div class="nav-actions">
            <div class="lang-switcher">
                <button type="button" class="btn btn-sm btn-outline lang-btn" aria-pressed="false" data-lang="fr" onclick="I18nService?.setLanguage('fr')">FR</button>
                <button type="button" class="btn btn-sm btn-outline lang-btn" aria-pressed="false" data-lang="en" onclick="I18nService?.setLanguage('en')">EN</button>
                <button type="button" class="btn btn-sm btn-outline lang-btn" aria-pressed="false" data-lang="ar" onclick="I18nService?.setLanguage('ar')">AR</button>
            </div>
            <button type="button" id="mobile-nav-toggle" class="action-btn" aria-label="Menu" data-i18n-aria-label="common_menu"><i data-lucide="menu"></i></button>
        </div>
    </div>
</header>
