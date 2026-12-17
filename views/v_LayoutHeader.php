<!-- ───────────────────────────── -->
<!-- En-tête et navigation — Gabin -->
<!-- ───────────────────────────── -->

<?php
// Ouvre la structure commune des pages connectées et construit le menu selon la rubrique active et les droits.
$currentUc = $_GET['uc'] ?? 'accueil';
$currentAction = $_GET['action'] ?? '';
$flash = getFlash();

// Les liens partagent la même structure : icône décorative et libellé accessible.
// On ne marque qu'une destination active, même si une page appartient à la flotte.
$navigation = [
    ['uc' => 'avions', 'action' => 'liste', 'label' => 'Avions', 'icon' => 'vols.png'],
    ['uc' => 'modeles', 'action' => 'liste', 'label' => 'Modèles d’avions', 'icon' => 'modeles.png'],
    ['uc' => 'aeroports', 'action' => 'liste', 'label' => 'Aéroports', 'icon' => 'aeroports.png'],
    ['uc' => 'mouvements', 'action' => 'liste', 'label' => 'Vols et mouvements', 'icon' => 'vols.png'],
    ['uc' => 'equipage', 'action' => 'listing', 'label' => 'Équipages', 'icon' => 'equipage.png'],
];

// Le lien d'affectation est masqué en consultation ; le contrôleur vérifie aussi les droits.
if (canEdit()) $navigation[] = ['uc' => 'equipage', 'action' => 'affectation', 'label' => 'Affectation équipage', 'icon' => 'affectation.png'];
$navigation[] = ['uc' => 'personnel', 'action' => 'liste', 'label' => 'Personnel', 'icon' => 'personnel.png'];
if (isAdmin()) $navigation[] = ['uc' => 'utilisateurs', 'action' => 'liste', 'label' => 'Utilisateurs', 'icon' => 'personnel.png'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Avionix') ?></title>
    <link rel="stylesheet" href="public/css/style.css?v=maquette-20261127">
    <link rel="icon" type="image/png" href="public/images/logo-unique.png">
</head>
<body>
<div class="app-layout">
    <aside class="sidebar" id="navigation">
        <?php // Le logo sert de retour au tableau de bord, y compris dans le menu compact. ?>
        <a class="sidebar-brand" href="index.php?uc=accueil&action=index" aria-label="Avionix — Tableau de bord" title="Tableau de bord" <?= $currentUc === 'accueil' ? 'aria-current="page"' : '' ?>>
            <img class="brand-mark" src="public/images/logo-unique.png" alt="" width="80" height="74">
            <span class="brand-caption"><strong>AVIONIX</strong><small>Gestion aérienne</small></span>
        </a>

        <nav class="sidebar-nav" aria-label="Navigation principale">
            <?php foreach ($navigation as $item): ?>
                <?php
                // Les pages d'affectation et de listing ont chacune leur état actif.
                $active = $currentUc === $item['uc'];
                if ($item['uc'] === 'equipage') {
                    $active = $active && (($currentAction === 'affectation') === ($item['action'] === 'affectation'));
                }
                ?>
                <a href="index.php?uc=<?= e($item['uc']) ?>&action=<?= e($item['action']) ?>"
                   class="nav-item <?= $active ? 'active' : '' ?>" title="<?= e($item['label']) ?>"
                   <?= $active ? 'aria-current="page"' : '' ?>>
                    <img class="nav-icon" src="public/images/navigation/<?= e($item['icon']) ?>" alt="" width="28" height="28">
                    <span class="nav-label"><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="user-badge">
                <strong><?= e($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></strong>
                <span class="badge badge-info"><?= e(strtoupper($_SESSION['user']['profil'] ?? $_SESSION['user']['role'] ?? 'CONSULTATION')) ?></span>
            </div>
            <form method="POST" action="index.php?uc=auth&action=deconnexion" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>"><button type="submit" class="btn btn-outline btn-sm btn-block" title="Déconnexion"><svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 4H4v16h5M14 8l4 4-4 4M8 12h10"/></svg><span class="nav-label">Déconnexion</span></button></form>
        </div>
    </aside>

    <main class="main-content" id="contenu">
        <header class="topbar">
            <button class="btn btn-outline menu-toggle" type="button" aria-expanded="false" aria-controls="navigation">Menu</button>
            <h1><?= e($pageTitle ?? 'Avionix') ?></h1>
        </header>

        <div class="container">
            <?php if ($flash): ?>
                <div role="status" class="alert alert-<?= e($flash['type']) ?>">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>
