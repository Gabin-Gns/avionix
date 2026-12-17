<!-- ─────────────────────── -->
<!-- Tableau de bord — Gabin -->
<!-- ─────────────────────── -->

<?php
// Affiche les compteurs et les derniers vols préparés par le contrôleur. Les cartes donnent accès aux rubriques correspondantes.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="stats-grid">
    <a href="index.php?uc=avions&action=liste" class="stat-card">
        <span class="stat-label">Flotte (Avions)</span>
        <strong class="stat-value"><?= (int)$stats['avions'] ?></strong>
        <span class="stat-link">Voir la flotte &rarr;</span>
    </a>
    <a href="index.php?uc=aeroports&action=liste" class="stat-card">
        <span class="stat-label">Aéroports</span>
        <strong class="stat-value"><?= (int)$stats['aeroports'] ?></strong>
        <span class="stat-link">Voir les aéroports &rarr;</span>
    </a>
    <a href="index.php?uc=mouvements&action=liste" class="stat-card">
        <span class="stat-label">Mouvements (Vols)</span>
        <strong class="stat-value"><?= (int)$stats['mouvements'] ?></strong>
        <span class="stat-link">Gérer les vols &rarr;</span>
    </a>
    <a href="index.php?uc=personnel&action=liste" class="stat-card">
        <span class="stat-label">Personnel Navigant</span>
        <strong class="stat-value"><?= (int)$stats['personnel'] ?></strong>
        <span class="stat-link">PNT &amp; PNC &rarr;</span>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h2>Derniers mouvements planifiés</h2>
        <a href="index.php?uc=mouvements&action=liste" class="btn btn-primary btn-sm">Tous les vols</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>N° Vol</th>
                    <th>Trajet</th>
                    <th>Départ</th>
                    <th>Arrivée</th>
                    <th>Avion affecté</th>
                    <th>Équipage</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prochainsVols as $vol): ?>
                <tr>
                    <td><strong><?= e($vol['numerovol']) ?></strong></td>
                    <td><span class="badge badge-neutral"><?= e($vol['iata_depart']) ?></span> &rarr; <span class="badge badge-neutral"><?= e($vol['iata_arrivee']) ?></span></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($vol['dateHeuredepart']))) ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($vol['dateheurearrivee']))) ?></td>
                    <td>
                        <?php if ($vol['avion_code']): ?>
                            <strong><?= e($vol['avion_code']) ?></strong> <small>(<?= e($vol['libmodele']) ?>)</small>
                        <?php else: ?>
                            <span class="badge badge-warning">Non affecté</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?uc=equipage&action=listing&idMouvement=<?= (int)$vol['id_mouvement'] ?>" class="btn btn-outline btn-sm">Listing équipage</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
