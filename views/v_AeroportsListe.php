<!-- ─────────────────────────── -->
<!-- Liste des aéroports — Gabin -->
<!-- ─────────────────────────── -->

<?php
// Présente les identifiants et coordonnées des aéroports. Les actions de modification s’affichent selon le profil.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Liste des aéroports</h2>
        <?php if (canEdit()): ?>
            <a href="index.php?uc=aeroports&action=formulaire" class="btn btn-primary">+ Ajouter un aéroport</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>OACI</th>
                    <th>IATA</th>
                    <th>Nom de l'aéroport</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <?php if (canEdit()): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aeroports as $ap): ?>
                <tr>
                    <td><code><?= e($ap['oaci']) ?></code></td>
                    <td><span class="badge badge-info"><?= e($ap['iata']) ?></span></td>
                    <td><strong><?= e($ap['nom']) ?></strong></td>
                    <td><?= e((string)$ap['latitude']) ?></td>
                    <td><?= e((string)$ap['longitude']) ?></td>
                    <?php if (canEdit()): ?>
                    <td class="actions-cell">
                        <a href="index.php?uc=aeroports&action=formulaire&id=<?= (int)$ap['id_aeroport'] ?>" class="btn btn-outline btn-sm">Modifier</a>
                        <form method="POST" action="index.php?uc=aeroports&action=supprimer&id=<?= (int)$ap['id_aeroport'] ?>" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>"><button type="submit" class="btn btn-danger btn-sm" >Supprimer</button></form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
