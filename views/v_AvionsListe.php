<!-- ─────────────────────── -->
<!-- Liste des avions — Mael -->
<!-- ─────────────────────── -->

<?php
// Affiche la flotte et les informations du modèle joint par le modèle MVC. Cette vue fournit aussi un accès à la liste des modèles.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Avions de la flotte</h2>
        <a href="index.php?uc=modeles&action=liste" class="btn btn-outline">Modèles d’avions</a>
        <?php if (canEdit()): ?>
            <a href="index.php?uc=avions&action=formulaire" class="btn btn-primary">+ Ajouter un avion</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code interne</th>
                    <th>Numéro de série</th>
                    <th>Modèle</th>
                    <th>Capacité (sièges)</th>
                    <?php if (canEdit()): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($avions as $a): ?>
                <tr>
                    <td>#<?= (int)$a['id_avion'] ?></td>
                    <td><strong><?= e($a['codeinterne']) ?></strong></td>
                    <td><code><?= e($a['numeroserie']) ?></code></td>
                    <td><?= e($a['libmodele']) ?></td>
                    <td><?= (int)$a['nbsiege'] ?> sièges</td>
                    <?php if (canEdit()): ?>
                    <td class="actions-cell">
                        <a href="index.php?uc=avions&action=formulaire&id=<?= (int)$a['id_avion'] ?>" class="btn btn-outline btn-sm">Modifier</a>
                        <form method="POST" action="index.php?uc=avions&action=supprimer&id=<?= (int)$a['id_avion'] ?>" class="inline-form">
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
