<?php $pageTitle = 'Mes Réservations'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <h1 data-i18n="ag_reservations_heading">Mes Réservations Anti-Gaspi</h1>
    <div style="display:grid;gap:1rem;margin-top:1.5rem;">
        <?php if (empty($reservations)): ?>
            <p data-i18n="ag_no_reservations">Aucune réservation pour le moment.</p>
        <?php else: foreach ($reservations as $r): ?>
            <div class="card" style="padding:1.25rem;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <strong><?php echo htmlspecialchars($r['offer_title']); ?></strong>
                    <div style="font-size:0.88rem;color:#52606d;"><?php echo htmlspecialchars($r['store_name'] . ' • ' . $r['customer_name']); ?></div>
                </div>
                <span class="badge" style="background:#e8f5e9;color:#174C35;padding:0.35rem 0.75rem;border-radius:8px;font-weight:700;"><?php echo htmlspecialchars($r['reservation_code']); ?></span>
            </div>
        <?php endforeach; endif; ?>
    </div>
</main>
