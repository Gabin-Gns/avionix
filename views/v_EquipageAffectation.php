<!-- ──────────────────────────────────────── -->
<!-- Affectation du personnel aux vols — Mael -->
<!-- ──────────────────────────────────────── -->

<?php
// Associe un membre et un rôle au mouvement sélectionné. Le formulaire transmet les identifiants utilisés côté serveur.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Affectation d'équipage à un mouvement</h2>
        <a href="index.php?uc=equipage&action=listing&idMouvement=<?= (int)$idMouvement ?>" class="btn btn-outline btn-sm">Voir le listing complet &rarr;</a>
    </div>

    <form method="GET" action="index.php" class="filter-bar">
        <input type="hidden" name="uc" value="equipage">
        <input type="hidden" name="action" value="affectation">
        <label for="idMouvement"><strong>Vol concerné :</strong></label>
        <select id="idMouvement" name="idMouvement" onchange="this.form.submit()">
            <?php foreach ($mouvements as $m): ?>
                <option value="<?= (int)$m['id_mouvement'] ?>" <?= ($mouvement && (int)$m['id_mouvement'] === (int)$mouvement['id_mouvement']) ? 'selected' : '' ?>>
                    Vol <?= e($m['numerovol']) ?> (<?= e($m['iata_depart']) ?> &rarr; <?= e($m['iata_arrivee']) ?>) — <?= $m['avion_code'] ? e($m['avion_code']) : 'Sans avion' ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($mouvement): ?>
    <form method="POST" action="index.php?uc=equipage&action=affecter" class="fieldset-box form-stack" style="margin-bottom: 1.5rem;">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id_mouvement" value="<?= (int)$mouvement['id_mouvement'] ?>">
        <div class="form-row">
            <div class="form-group">
                <label for="id_personnel">Membre du personnel *</label>
                <select id="id_personnel" name="id_personnel" required>
                    <option value="">-- Choisir un PNT ou PNC --</option>
                    <?php foreach ($personnels as $p): ?>
                        <option value="<?= (int)$p['id_personnel'] ?>">
                            [<?= e($p['categorie']) ?>] <?= e($p['nom'] . ' ' . $p['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="id_role">Rôle sur ce vol *</label>
                <select id="id_role" name="id_role" required>
                    <option value="">-- Choisir un rôle --</option>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= (int)$r['id_role'] ?>"><?= e($r['librole']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="justify-content: center;">
                <label class="checkbox-item" style="margin-top: 1.4rem;">
                    <input type="checkbox" name="present" value="1" checked> Présent à l'appel
                </label>
            </div>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">+ Affecter au vol <?= e($mouvement['numerovol']) ?></button>
        </div>
    </form>

    <?php if ($verification && $verification['avion_affecte']): ?>
    <div class="composition-grid" style="margin-bottom: 1.5rem;">
        <?php foreach ($verification['details'] as $det): ?>
        <div class="comp-card <?= $det['est_complet'] ? 'comp-ok' : 'comp-missing' ?>">
            <span><?= e($det['librole']) ?></span>
            <strong><?= $det['assigne'] ?> / <?= $det['requis'] ?></strong>
            <small><?= $det['est_complet'] ? 'Complet' : 'Manque ' . $det['manquant'] ?></small>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Rôle</th>
                    <th>Membre</th>
                    <th>Catégorie</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipage as $eq): ?>
                <tr>
                    <td><strong><?= e($eq['librole']) ?></strong></td>
                    <td><?= e($eq['prenom'] . ' ' . $eq['nom']) ?></td>
                    <td><span class="badge badge-info"><?= e($eq['categorie']) ?></span></td>
                    <td>
                        <form method="POST" action="index.php?uc=equipage&action=retirer&from=affectation&idMouvement=<?= (int)$mouvement['id_mouvement'] ?>&idPersonnel=<?= (int)$eq['id_personnel'] ?>" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>"><button type="submit" class="btn btn-danger btn-sm">Retirer</button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
