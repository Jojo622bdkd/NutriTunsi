<?php $pageTitle = 'Mon Profil'; ?>
<main class="dashboard-page container">
    <div class="page-heading"><div><span class="eyebrow">Espace personnel</span><h1>Bonjour, <?php echo htmlspecialchars($profile['full_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h1><p>Gérez vos informations et vos préférences personnelles.</p></div><span class="role-pill"><i data-lucide="badge-check"></i><?php echo htmlspecialchars($profile['role_label'] ?? 'Utilisateur', ENT_QUOTES, 'UTF-8'); ?></span></div>
    <div class="profile-grid">
        <section class="panel-card"><div class="panel-heading"><span class="panel-icon"><i data-lucide="user-round-cog"></i></span><div><h2>Informations du profil</h2><p>Vos informations personnelles</p></div></div>
            <form id="profile-form" class="form-stack">
                <div class="form-group"><label for="profile-name">Nom complet</label><input id="profile-name" type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($profile['full_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required></div>
                <div class="form-group"><label for="profile-bio">Bio</label><textarea id="profile-bio" name="bio" class="form-control" rows="3" placeholder="Parlez un peu de vous..."><?php echo htmlspecialchars($profile['bio'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea></div>
                <div class="form-row"><div class="form-group"><label for="profile-language">Langue</label><select id="profile-language" name="language" class="form-control"><?php foreach (['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'] as $k => $lbl): ?><option value="<?php echo $k; ?>" <?php echo ($profile['language'] ?? 'fr') === $k ? 'selected' : ''; ?>><?php echo $lbl; ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label for="profile-diet">Préférence alimentaire</label><input id="profile-diet" type="text" name="dietary_preference" class="form-control" value="<?php echo htmlspecialchars($profile['dietary_preference'] ?? 'balanced', ENT_QUOTES, 'UTF-8'); ?>"></div></div>
                <div class="form-actions"><button type="submit" class="btn btn-primary">Enregistrer les modifications</button><button type="button" id="logout-btn" class="btn btn-soft">Déconnexion</button></div>
            </form>
        </section>
        <aside class="panel-card notifications-panel"><div class="panel-heading"><span class="panel-icon panel-icon-amber"><i data-lucide="bell-ring"></i></span><div><h2>Notifications</h2><p>Les dernières informations de votre compte</p></div></div>
            <ul class="notification-list">
                <?php if (empty($notifications)): ?><li class="empty-state"><i data-lucide="bell-off"></i><span>Aucune notification pour le moment.</span></li>
                <?php else: foreach ($notifications as $n): ?><li class="notification-item"><span class="notification-dot"></span><div><strong><?php echo htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8'); ?></strong><p><?php echo htmlspecialchars($n['message'], ENT_QUOTES, 'UTF-8'); ?></p><small><?php echo htmlspecialchars((string)($n['created_at'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></small></div></li><?php endforeach; endif; ?>
            </ul>
        </aside>
    </div>
</main>
<script>
document.getElementById('profile-form').addEventListener('submit', async (e) => { e.preventDefault(); const res = await ApiClient.post('index.php?api=update-profile', Object.fromEntries(new FormData(e.target))); NutriTunsi.showToast(res.message || 'Mis à jour', res.success ? 'success' : 'error'); });
document.getElementById('logout-btn').addEventListener('click', async () => { const res = await ApiClient.post('index.php?api=logout', {}); if (res.success) window.location.href = 'index.php?page=login'; });
</script>
