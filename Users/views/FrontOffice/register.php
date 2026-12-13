<?php $pageTitle = 'Inscription'; ?>
<main class="auth-page container">
    <section class="auth-aside"><span class="eyebrow">Bienvenue chez NutriTunsi</span><h1>Créez votre espace personnel.</h1><p>Quelques informations suffisent pour commencer à personnaliser votre expérience.</p><div class="auth-aside-mark"><i data-lucide="sprout"></i><span>NutriTunsi</span></div></section>
    <section class="auth-card card">
        <div class="auth-card-heading"><span class="auth-icon"><i data-lucide="user-plus"></i></span><h2>Créer un compte</h2><p>Complétez les champs ci-dessous.</p></div>
        <form id="register-form" class="form-stack">
            <div class="form-group"><label for="register-name">Nom complet</label><input id="register-name" type="text" name="full_name" class="form-control" placeholder="Votre nom complet" autocomplete="name" minlength="2" required></div>
            <div class="form-group"><label for="register-email">Adresse email</label><input id="register-email" type="email" name="email" class="form-control" placeholder="nom@exemple.com" autocomplete="email" required></div>
            <div class="form-group"><label for="register-password">Mot de passe</label><input id="register-password" type="password" name="password" class="form-control" placeholder="6 caractères minimum" minlength="6" autocomplete="new-password" required></div>
            <div class="form-group"><label for="register-language">Langue préférée</label><select id="register-language" name="language" class="form-control"><option value="fr">Français</option><option value="en">English</option><option value="ar">العربية</option></select></div>
            <button type="submit" class="btn btn-primary btn-block">Créer mon compte <i data-lucide="arrow-right"></i></button>
        </form>
        <p class="auth-switch">Vous avez déjà un compte ? <a href="index.php?page=login">Se connecter</a></p>
    </section>
</main>
<script>
document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault(); const button = e.submitter; button.disabled = true;
    const res = await ApiClient.post('index.php?api=register', Object.fromEntries(new FormData(e.target)));
    if (res.success) { window.location.href = 'index.php?page=profile'; }
    else { NutriTunsi.showToast(res.message || 'Erreur lors de la création du compte', 'error'); button.disabled = false; }
});
</script>
