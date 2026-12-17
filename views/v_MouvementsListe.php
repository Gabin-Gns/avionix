<!-- ───────────────────── -->
<!-- Liste des vols — Mael -->
<!-- ───────────────────── -->

<?php
// Affiche les trajets, les horaires, la durée et l’état des équipages avec un lien vers la composition de chaque vol.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Mouvements aériens</h2>
        <a href="index.php?uc=equipage&action=listing" class="btn btn-outline">Équipages</a>
        <?php if (canEdit()): ?>
            <a href="index.php?uc=mouvements&action=formulaire" class="btn btn-primary">+ Nouveau vol</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>N° Vol</th>
                    <th>Départ &rarr; Arrivée</th>
                    <th>Horaires</th>
                    <th>Distance / Durée</th>
                    <th>Passagers</th>
                    <th>Avion affecté</th>
                    <th>Équipage</th>
                    <th>Retard</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mouvements as $mv): ?>
                <?php
                    $assigne = (int)$mv['nb_equipage_assigne'];
                    $requis = (int)$mv['nb_equipage_requis'];
                    $complet = $mv['equipage_complet'];
                ?>
                <tr>
                    <td><strong><?= e($mv['numerovol']) ?></strong></td>
                    <td>
                        <span class="badge badge-neutral" title="<?= e($mv['nom_depart']) ?>"><?= e($mv['iata_depart']) ?></span>
                        &rarr;
                        <span class="badge badge-neutral" title="<?= e($mv['nom_arrivee']) ?>"><?= e($mv['iata_arrivee']) ?></span>
                    </td>
                    <td>
                        <small>Dép : <?= e(date('d/m/Y H:i', strtotime($mv['dateHeuredepart']))) ?><br>
                        Arr : <?= e(date('d/m/Y H:i', strtotime($mv['dateheurearrivee']))) ?></small>
                    </td>
                    <td><?= (int)$mv['distance'] ?> km<br><small><?= (int)$mv['dureevol'] ?> min</small></td>
                    <td><?= (int)$mv['nbpassagers'] ?><?= $mv['nbsiege'] ? ' / ' . (int)$mv['nbsiege'] : '' ?></td>
                    <td>
                        <?php if ($mv['avion_code']): ?>
                            <strong><?= e($mv['avion_code']) ?></strong><br><small><?= e($mv['libmodele']) ?></small>
                        <?php else: ?>
                            <span class="badge badge-warning">À affecter</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($mv['id_avion'] === null): ?>
                            <span class="badge badge-neutral">Sans avion</span>
                        <?php elseif ($complet): ?>
                            <span class="badge badge-success">Complet (<?= $assigne ?>/<?= $requis ?>)</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Incomplet (<?= $assigne ?>/<?= $requis ?>)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ((int)$mv['total_retard'] > 0): ?>
                            <span class="badge badge-danger">+<?= (int)$mv['total_retard'] ?> min</span>
                        <?php else: ?>
                            <span class="badge badge-success">À l'heure</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions-cell">
                        <a href="index.php?uc=equipage&action=listing&idMouvement=<?= (int)$mv['id_mouvement'] ?>" class="btn btn-outline btn-sm">Équipage</a>
                        <?php if (canEdit()): ?>
                            <a href="index.php?uc=mouvements&action=formulaire&id=<?= (int)$mv['id_mouvement'] ?>" class="btn btn-outline btn-sm">Modifier</a>
                            <form method="POST" action="index.php?uc=mouvements&action=supprimer&id=<?= (int)$mv['id_mouvement'] ?>" class="inline-form">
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
