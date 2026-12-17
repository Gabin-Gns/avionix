<!-- ─────────────────────────────── -->
<!-- Formulaire de connexion — Matei -->
<!-- ─────────────────────────────── -->

<?php
// Affiche le formulaire public de connexion et les messages de session. La vérification des identifiants se fait dans le contrôleur.
$flash = getFlash(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Avionix</title>
    <link rel="stylesheet" href="public/css/style.css?v=maquette-20261127">
    <link rel="icon" type="image/png" href="public/images/logo-unique.png">
</head>
<body class="login-body">
    <main class="login-layout">
    <?php // Le panneau de marque suit la diagonale de la maquette sur ordinateur. ?>
    <div class="login-visual">
        <img src="public/images/logo-full.png" alt="Avionix" width="300" height="112">
    </div>
    <div class="login-card">
        <div class="login-header">
            <h1>Bon retour !</h1>
            <p>Connecte-toi pour accéder à Avionix.</p>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?uc=auth&action=verifier" class="form-stack">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" autocomplete="username" placeholder="nom@exemple.fr" required autofocus>
            </div>
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>
    </div>
</main>
</body>
<script src="public/js/script.js"></script>
</html>
