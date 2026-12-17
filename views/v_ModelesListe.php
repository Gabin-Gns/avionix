<!-- ──────────────────────────────── -->
<!-- Liste des modèles d’avion — Mael -->
<!-- ──────────────────────────────── -->

<?php
// Résume les modèles d’avion, leur capacité et les exigences de composition des équipages.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <a href="index.php?uc=avions&action=liste" class="btn btn-outline">Retour à la flotte</a>
        <h2>Liste des modèles &amp; composition équipage exigée</h2>
        <?php if (canEdit()): ?>
            <a href="index.php?uc=modeles&action=formulaire" class="btn btn-primary">+ Nouveau modèle</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Libellé du modèle</th>
                    <th>Nombre de sièges</th>
                    <th>Avions en flotte</th>
                    <th>Exigences équipage (Table <code>exige</code>)</th>
                    <?php if (canEdit()): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modeles as $m): ?>
                <tr>
                    <td>#<?= (int)$m['id_modele'] ?></td>
                    <td><strong><?= e($m['libmodele']) ?></strong></td>
                    <td><?= (int)$m['nbsiege'] ?> sièges</td>
                    <td><span class="badge badge-info"><?= (int)$m['nb_avions'] ?> avion(s)</span></td>
                    <td>
                        <?php foreach ($m['exigences'] as $ex): ?>
                            <?php if ((int)$ex['nombremaximum'] > 0): ?>
                                <span class="badge badge-neutral"><?= (int)$ex['nombremaximum'] ?> &times; <?= e($ex['librole']) ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </td>
                    <?php if (canEdit()): ?>
                    <td class="actions-cell">
                        <a href="index.php?uc=modeles&action=formulaire&id=<?= (int)$m['id_modele'] ?>" class="btn btn-outline btn-sm">Modifier</a>
                        <form method="POST" action="index.php?uc=modeles&action=supprimer&id=<?= (int)$m['id_modele'] ?>" class="inline-form">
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
