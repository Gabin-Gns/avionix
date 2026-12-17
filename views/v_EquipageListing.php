<!-- ──────────────────────────────── -->
<!-- Composition des équipages — Mael -->
<!-- ──────────────────────────────── -->

<?php
// Présente les membres du vol sélectionné et la vérification des effectifs par rôle.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Listing équipage &amp; vérification de conformité</h2>
        <?php if (canEdit() && $mouvement): ?>
            <a href="index.php?uc=equipage&action=affectation&idMouvement=<?= (int)$mouvement['id_mouvement'] ?>" class="btn btn-primary">+ Affecter un membre</a>
        <?php endif; ?>
    </div>

    <form method="GET" action="index.php" class="filter-bar">
        <input type="hidden" name="uc" value="equipage">
        <input type="hidden" name="action" value="listing">
        <label for="idMouvement"><strong>Sélectionner un vol :</strong></label>
        <select id="idMouvement" name="idMouvement" onchange="this.form.submit()">
            <?php foreach ($mouvements as $m): ?>
                <option value="<?= (int)$m['id_mouvement'] ?>" <?= ($mouvement && (int)$m['id_mouvement'] === (int)$mouvement['id_mouvement']) ? 'selected' : '' ?>>
                    Vol <?= e($m['numerovol']) ?> (<?= e($m['iata_depart']) ?> &rarr; <?= e($m['iata_arrivee']) ?>) — <?= e(date('d/m/Y H:i', strtotime($m['dateHeuredepart']))) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($mouvement && $verification): ?>
        <div class="status-banner <?= !$verification['avion_affecte'] ? 'banner-warning' : ($verification['complet'] ? 'banner-success' : 'banner-danger') ?>">
            <?php if (!$verification['avion_affecte']): ?>
                <strong>Attention :</strong> Aucun avion n'est encore affecté à ce vol. Affectez d'abord un avion pour calculer la composition requise.
            <?php elseif ($verification['complet']): ?>
                <strong>Équipage au complet (<?= $verification['total_assigne'] ?> / <?= $verification['total_requis'] ?>) :</strong> Toutes les exigences du modèle <em><?= e($mouvement['libmodele']) ?></em> sont satisfaites.
            <?php else: ?>
                <strong>Équipage incomplet (<?= $verification['total_assigne'] ?> / <?= $verification['total_requis'] ?>) :</strong> Des postes requis pour le modèle <em><?= e($mouvement['libmodele']) ?></em> restent à pourvoir.
            <?php endif; ?>
        </div>

        <?php if ($verification['avion_affecte']): ?>
        <h3 style="margin: 1rem 0 0.5rem;">Composition de l'équipage (Exigences du modèle <?= e($mouvement['libmodele']) ?>)</h3>
        <div class="composition-grid">
            <?php foreach ($verification['details'] as $det): ?>
            <div class="comp-card <?= $det['est_complet'] ? 'comp-ok' : 'comp-missing' ?>">
                <span><?= e($det['librole']) ?></span>
                <strong><?= $det['assigne'] ?> / <?= $det['requis'] ?></strong>
                <small><?= $det['est_complet'] ? 'Complet' : 'Manque ' . $det['manquant'] ?></small>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <h3 style="margin: 1.5rem 0 0.5rem;">Membres attribués au mouvement <?= e($mouvement['numerovol']) ?></h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Rôle</th>
                        <th>Membre du personnel</th>
                        <th>Catégorie</th>
                        <th>Téléphone</th>
                        <th>Présence</th>
                        <?php if (canEdit()): ?><th>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($equipage)): ?>
                        <tr><td colspan="6">Aucun membre d'équipage attribué à ce vol.</td></tr>
                    <?php else: ?>
                        <?php foreach ($equipage as $eq): ?>
                        <tr>
                            <td><strong><?= e($eq['librole']) ?></strong></td>
                            <td><?= e($eq['prenom'] . ' ' . $eq['nom']) ?></td>
                            <td><span class="badge <?= $eq['categorie'] === 'PNT' ? 'badge-info' : 'badge-neutral' ?>"><?= e($eq['categorie']) ?></span></td>
                            <td><?= e($eq['portable']) ?></td>
                            <td>
                                <?php if ($eq['present']): ?>
                                    <span class="badge badge-success">Présent</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Absent</span>
                                <?php endif; ?>
                            </td>
                            <?php if (canEdit()): ?>
                            <td class="actions-cell">
                                <form method="POST" action="index.php?uc=equipage&action=togglePresent&idMouvement=<?= (int)$mouvement['id_mouvement'] ?>&idPersonnel=<?= (int)$eq['id_personnel'] ?>" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>"><button type="submit" class="btn btn-outline btn-sm">Basculer présence</button></form>
                                <form method="POST" action="index.php?uc=equipage&action=retirer&from=listing&idMouvement=<?= (int)$mouvement['id_mouvement'] ?>&idPersonnel=<?= (int)$eq['id_personnel'] ?>" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>"><button type="submit" class="btn btn-danger btn-sm" >Retirer</button></form>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
