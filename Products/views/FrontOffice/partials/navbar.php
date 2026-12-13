<header class="navbar">
 <div class="container nav-container">
  <a href="index.php" class="brand-logo"><div class="brand-icon-wrapper"><i data-lucide="leaf" style="width:22px;height:22px;"></i></div><span><span data-i18n="brand_name">NutriTunsi</span><span class="dot">.</span></span></a>
  <nav><ul class="nav-links" id="nav-links">
   <li><a href="index.php?page=home" class="nav-link <?php echo $activePage==='home'?'active':''; ?>" data-i18n="nav_products">Produits du Terroir</a></li>
   <li><a href="index.php?page=seasonal" class="nav-link <?php echo $activePage==='seasonal'?'active':''; ?>" data-i18n="nav_seasonal">Calendrier Saisonnier</a></li>
   <li><a href="index.php?page=producers" class="nav-link <?php echo $activePage==='producers'?'active':''; ?>" data-i18n="nav_producers">Producteurs</a></li>
  </ul></nav>
  <div class="nav-actions" style="display:flex;align-items:center;gap:.6rem;"><div class="lang-switcher" style="display:flex;gap:.25rem" role="group" aria-label="Language">
   <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="fr" aria-label="Français">FR</button>
   <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="en" aria-label="English">EN</button>
   <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="ar" aria-label="العربية">AR</button>
  </div><button type="button" id="mobile-nav-toggle" class="action-btn mobile-nav-toggle" aria-label="Menu"><i data-lucide="menu"></i></button></div>
 </div>
</header>
