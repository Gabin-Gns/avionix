<!-- ───────────────────────── -->
<!-- Liste du personnel — Mael -->
<!-- ───────────────────────── -->

<?php
// Affiche le personnel et propose la fiche PNT ou PNC selon la catégorie de chaque membre.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Liste du personnel navigant (PNT &amp; PNC)</h2>
        <?php if (canEdit()): ?>
            <a href="index.php?uc=personnel&action=formulaire" class="btn btn-primary">+ Ajouter un membre</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom &amp; Prénom</th>
                    <th>Téléphone (<code>portable</code>)</th>
                    <th>Catégorie</th>
                    <th>Spécificité (Heures vol / Langues)</th>
                    <th>Fiche &amp; Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($personnels as $p): ?>
                <tr>
                    <td>#<?= (int)$p['id_personnel'] ?></td>
                    <td><strong><?= e($p['nom']) ?></strong> <?= e($p['prenom']) ?></td>
                    <td><?= e($p['portable']) ?></td>
                    <td>
                        <?php if ($p['categorie'] === 'PNT'): ?>
                            <span class="badge badge-info">PNT (Technique)</span>
                        <?php else: ?>
                            <span class="badge badge-success">PNC (Commercial)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['categorie'] === 'PNT'): ?>
                            <strong><?= number_format((int)$p['nbheurevol'], 0, ',', ' ') ?> h</strong> de vol
                        <?php else: ?>
                            <?= e($p['langues'] ?: 'Aucune langue renseignée') ?>
                        <?php endif; ?>
                    </td>
                    <td class="actions-cell">
                        <?php if ($p['categorie'] === 'PNT'): ?>
                            <a href="index.php?uc=personnel&action=fichePnt&id=<?= (int)$p['id_personnel'] ?>" class="btn btn-primary btn-sm"><img class="action-icon" src="public/images/navigation/fiche.png" alt="" width="18" height="18">Fiche PNT</a>
                        <?php else: ?>
                            <a href="index.php?uc=personnel&action=fichePnc&id=<?= (int)$p['id_personnel'] ?>" class="btn btn-primary btn-sm"><img class="action-icon" src="public/images/navigation/fiche.png" alt="" width="18" height="18">Fiche PNC</a>
                        <?php endif; ?>
                        <?php if (canEdit()): ?>
                            <a href="index.php?uc=personnel&action=formulaire&id=<?= (int)$p['id_personnel'] ?>" class="btn btn-outline btn-sm">Modifier</a>
                            <form method="POST" action="index.php?uc=personnel&action=supprimer&id=<?= (int)$p['id_personnel'] ?>" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>"><button type="submit" class="btn btn-danger btn-sm" >Supprimer</button></form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
