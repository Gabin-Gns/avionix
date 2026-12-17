<!-- ──────────────────────────────────────────── -->
<!-- Fiche du personnel navigant technique — Mael -->
<!-- ──────────────────────────────────────────── -->

<?php
// Présente la fiche du personnel navigant technique, ses heures de vol et son historique des affectations.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Fiche PNT — Personnel Navigant Technique</h2>
        <div class="actions-cell">
            <?php if (canEdit()): ?>
                <a href="index.php?uc=personnel&action=formulaire&id=<?= (int)$membre['id_personnel'] ?>" class="btn btn-primary btn-sm">Modifier la fiche</a>
            <?php endif; ?>
            <a href="index.php?uc=personnel&action=liste" class="btn btn-outline btn-sm">&larr; Liste personnel</a>
        </div>
    </div>

    <div class="profile-grid">
        <div class="profile-item">
            <span class="stat-label">Identifiant</span>
            <strong>#<?= (int)$membre['id_personnel'] ?></strong>
        </div>
        <div class="profile-item">
            <span class="stat-label">Nom &amp; Prénom</span>
            <strong><?= e($membre['prenom'] . ' ' . $membre['nom']) ?></strong>
        </div>
        <div class="profile-item">
            <span class="stat-label">Téléphone portable</span>
            <strong><?= e($membre['portable']) ?></strong>
        </div>
        <div class="profile-item">
            <span class="stat-label">Expérience (Heures de vol)</span>
            <strong class="text-primary"><?= number_format((int)$membre['nbheurevol'], 0, ',', ' ') ?> heures</strong>
        </div>
    </div>

    <h3 style="margin: 1.5rem 0 0.75rem;">Historique des vols affectés</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>N° Vol</th>
                    <th>Trajet</th>
                    <th>Date départ</th>
                    <th>Rôle occupé</th>
                    <th>Présence</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($vols)): ?>
                    <tr><td colspan="5">Aucun vol affecté à ce PNT.</td></tr>
                <?php else: ?>
                    <?php foreach ($vols as $v): ?>
                    <tr>
                        <td><strong><?= e($v['numerovol']) ?></strong></td>
                        <td><?= e($v['iata_depart']) ?> &rarr; <?= e($v['iata_arrivee']) ?></td>
                        <td><?= e(date('d/m/Y H:i', strtotime($v['dateHeuredepart']))) ?></td>
                        <td><span class="badge badge-info"><?= e($v['librole']) ?></span></td>
                        <td><?= $v['present'] ? '<span class="badge badge-success">Présent</span>' : '<span class="badge badge-danger">Absent</span>' ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
