<?php $pageTitle = 'Connexion'; ?>
<main class="auth-page container">
    <section class="auth-aside"><span class="eyebrow">Heureux de vous revoir</span><h1>Reconnectez-vous à votre espace.</h1><p>Retrouvez vos préférences et les informations importantes de votre compte NutriTunsi.</p><div class="auth-aside-mark"><i data-lucide="leaf"></i><span>NutriTunsi</span></div></section>
    <section class="auth-card card">
        <div class="auth-card-heading"><span class="auth-icon"><i data-lucide="user-round"></i></span><h2>Connexion</h2><p>Entrez vos identifiants pour continuer.</p></div>
        <form id="login-form" class="form-stack">
            <div class="form-group"><label for="login-email">Adresse email</label><input id="login-email" type="email" name="email" class="form-control" placeholder="nom@exemple.com" autocomplete="email" required></div>
            <div class="form-group"><label for="login-password">Mot de passe</label><input id="login-password" type="password" name="password" class="form-control" placeholder="Votre mot de passe" autocomplete="current-password" required></div>
            <button type="submit" class="btn btn-primary btn-block">Se connecter <i data-lucide="arrow-right"></i></button>
        </form>
        <p class="auth-switch">Vous n'avez pas encore de compte ? <a href="index.php?page=register">Créer un compte</a></p>
    </section>
</main>
<script>
document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault(); const button = e.submitter; button.disabled = true;
    const res = await ApiClient.post('index.php?api=login', Object.fromEntries(new FormData(e.target)));
    if (res.success) { window.location.href = 'index.php?page=profile'; }
    else { NutriTunsi.showToast(res.message || 'Erreur de connexion', 'error'); button.disabled = false; }
});
</script>
