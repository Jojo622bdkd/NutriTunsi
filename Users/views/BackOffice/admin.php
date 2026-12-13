<?php $pageTitle = 'Administration Comptes'; ?>
<main class="dashboard-page container admin-page">
    <div class="page-heading"><div><span class="eyebrow">Espace administration</span><h1>Gestion des utilisateurs</h1><p>Consultez les comptes et gérez leur statut depuis un seul espace.</p></div><span class="role-pill role-pill-admin"><i data-lucide="shield-check"></i>Administrateur</span></div>
    <section class="admin-summary-grid">
        <article class="summary-card"><span class="summary-icon"><i data-lucide="users"></i></span><div><small>Comptes enregistrés</small><strong><?php echo count($users); ?></strong></div></article>
        <article class="summary-card"><span class="summary-icon summary-icon-green"><i data-lucide="user-check"></i></span><div><small>Comptes actifs</small><strong><?php echo count(array_filter($users, static fn($u) => ($u['status'] ?? '') === 'active')); ?></strong></div></article>
        <article class="summary-card"><span class="summary-icon summary-icon-amber"><i data-lucide="flag"></i></span><div><small>Signalements</small><strong><?php echo count($reports); ?></strong></div></article>
    </section>
    <section class="panel-card admin-table-card"><div class="panel-heading admin-table-heading"><div><h2>Liste des comptes</h2><p>Modifiez le statut d'un utilisateur si nécessaire.</p></div><span class="table-count"><?php echo count($users); ?> comptes</span></div>
        <div class="table-responsive"><table class="data-table"><thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th></tr></thead><tbody>
            <?php foreach ($users as $u): ?><tr><td class="muted-cell">#<?php echo (int)$u['id']; ?></td><td><strong><?php echo htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8'); ?></strong></td><td><?php echo htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($u['label_fr'], ENT_QUOTES, 'UTF-8'); ?></td><td><select class="status-select" aria-label="Statut de <?php echo htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8'); ?>" onchange="updateStatus(<?php echo (int)$u['id']; ?>, this.value)"><?php foreach (['active' => 'Actif', 'inactive' => 'Inactif', 'banned' => 'Banni', 'pending' => 'En attente'] as $st => $label): ?><option value="<?php echo $st; ?>" <?php echo $u['status'] === $st ? 'selected' : ''; ?>><?php echo $label; ?></option><?php endforeach; ?></select></td></tr><?php endforeach; ?>
            <?php if (empty($users)): ?><tr><td colspan="5" class="empty-table">Aucun utilisateur trouvé.</td></tr><?php endif; ?>
        </tbody></table></div>
    </section>
</main>
<script>
async function updateStatus(id, status) { const res = await ApiClient.post('index.php?api=admin-status', { id, status }); NutriTunsi.showToast(res.message || 'Statut mis à jour', res.success ? 'success' : 'error'); }
</script>
