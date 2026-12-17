<!-- ────────────────────────── -->
<!-- Formulaire des vols — Mael -->
<!-- ────────────────────────── -->

<?php
// Réunit le trajet, les horaires et l’avion dans un même formulaire. Une section distincte gère les retards du vol existant.
$formState = consumeForm('mouvements');
$formValues = array_replace($mouvement ?? [], $formState['values']);
$formErrors = $formState['errors'];
?>
<?php require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $mouvement ? 'Formulaire vol : ' . e($formValues['numerovol']) : 'Formulaire vol (Nouveau mouvement)' ?></h2>
        <a href="index.php?uc=mouvements&action=liste" class="btn btn-outline btn-sm">&larr; Retour aux vols</a>
    </div>
    <form method="POST" action="index.php?uc=mouvements&action=enregistrer" class="form-stack">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id_mouvement" value="<?= (int)($formValues['id_mouvement'] ?? 0) ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="numerovol">Numéro de vol *</label>
                <input type="number" min="1" max="2147483647" id="numerovol" name="numerovol" placeholder="Ex : 405" value="<?= e($formValues['numerovol'] ?? '') ?>" required <?= fieldAttributes('numerovol', $formErrors) ?>>
                <?= fieldError('numerovol', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="id_avion">Avion affecté *</label>
                <select id="id_avion" name="id_avion" required <?= fieldAttributes('id_avion', $formErrors) ?>>
                    <option value="">-- Choisir un avion --</option>
                    <?php foreach ($avions as $av): ?>
                        <option value="<?= (int)$av['id_avion'] ?>" <?= ((int)($formValues['id_avion'] ?? 0) === (int)$av['id_avion']) ? 'selected' : '' ?>>
                            <?= e($av['codeinterne']) ?> - <?= e($av['libmodele']) ?> (<?= (int)$av['nbsiege'] ?> sièges)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= fieldError('id_avion', $formErrors) ?>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="id_aeroport_depart">Aéroport de départ *</label>
                <select id="id_aeroport_depart" name="id_aeroport_depart" required <?= fieldAttributes('id_aeroport_depart', $formErrors) ?>>
                    <?php foreach ($aeroports as $ap): ?>
                        <option value="<?= (int)$ap['id_aeroport'] ?>" <?= ((int)($formValues['id_aeroport_depart'] ?? 0) === (int)$ap['id_aeroport']) ? 'selected' : '' ?>>
                            [<?= e($ap['iata']) ?> / <?= e($ap['oaci']) ?>] <?= e($ap['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= fieldError('id_aeroport_depart', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="id_aeroport_arrivee">Aéroport d'arrivée *</label>
                <select id="id_aeroport_arrivee" name="id_aeroport_arrivee" required <?= fieldAttributes('id_aeroport_arrivee', $formErrors) ?>>
                    <?php foreach ($aeroports as $ap): ?>
                        <option value="<?= (int)$ap['id_aeroport'] ?>" <?= ((int)($formValues['id_aeroport_arrivee'] ?? 0) === (int)$ap['id_aeroport']) ? 'selected' : '' ?>>
                            [<?= e($ap['iata']) ?> / <?= e($ap['oaci']) ?>] <?= e($ap['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= fieldError('id_aeroport_arrivee', $formErrors) ?>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="dateHeuredepart">Date et heure de départ *</label>
                <input type="datetime-local" id="dateHeuredepart" name="dateHeuredepart"
                       value="<?= !empty($formValues['dateHeuredepart']) ? e(str_replace(' ', 'T', substr($formValues['dateHeuredepart'], 0, 16))) : '' ?>" required <?= fieldAttributes('dateHeuredepart', $formErrors) ?>>
                <?= fieldError('dateHeuredepart', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="dateheurearrivee">Date et heure d'arrivée *</label>
                <input type="datetime-local" id="dateheurearrivee" name="dateheurearrivee"
                       value="<?= !empty($formValues['dateheurearrivee']) ? e(str_replace(' ', 'T', substr($formValues['dateheurearrivee'], 0, 16))) : '' ?>" required <?= fieldAttributes('dateheurearrivee', $formErrors) ?>>
                <?= fieldError('dateheurearrivee', $formErrors) ?>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="distance">Distance (km) *</label>
                <input type="number" id="distance" name="distance" min="1" value="<?= (int)($formValues['distance'] ?? 500) ?>" required <?= fieldAttributes('distance', $formErrors) ?>>
                <?= fieldError('distance', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="dureevol">Durée calculée (minutes)</label>
                <input type="number" id="dureevol" name="dureevol" readonly min="1" value="<?= (int)($formValues['dureevol'] ?? 60) ?>" required <?= fieldAttributes('dureevol', $formErrors) ?>>
                <?= fieldError('dureevol', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="nbpassagers">Nombre de passagers *</label>
                <input type="number" id="nbpassagers" name="nbpassagers" min="0" value="<?= (int)($formValues['nbpassagers'] ?? 0) ?>" required <?= fieldAttributes('nbpassagers', $formErrors) ?>>
                <?= fieldError('nbpassagers', $formErrors) ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer le vol</button>
            <a href="index.php?uc=mouvements&action=liste" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php // ─── Mael — Retards du vol ─── ?>
<?php if ($mouvement): ?>
<div class="card form-card">
    <div class="card-header">
        <h2>Retards du vol</h2>
    </div>

    <?php if (!empty($retards)): ?>
    <div class="table-responsive" style="margin-bottom: 1rem;">
        <table>
            <thead>
                <tr>
                    <th>Raison du retard</th>
                    <th>Durée</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($retards as $r): ?>
                <tr>
                    <td><?= e($r['raison']) ?></td>
                    <td><span class="badge badge-danger">+<?= (int)$r['duree'] ?> min</span></td>
                    <td>
                        <form method="POST" action="index.php?uc=mouvements&action=supprimerRetard&idRetard=<?= (int)$r['id_retard'] ?>&idMouvement=<?= (int)$formValues['id_mouvement'] ?>" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>"><button type="submit" class="btn btn-danger btn-sm">Supprimer</button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <form method="POST" action="index.php?uc=mouvements&action=ajouterRetard" class="form-row">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id_mouvement" value="<?= (int)$formValues['id_mouvement'] ?>">
        <div class="form-group" style="flex: 2;">
            <label for="raison">Raison du retard</label>
            <input type="text" id="raison" name="raison" placeholder="Ex: Conditions météorologiques / Trafic ATC" required <?= fieldAttributes('raison', $formErrors) ?>>
                <?= fieldError('raison', $formErrors) ?>
        </div>
        <div class="form-group">
            <label for="duree">Durée (min)</label>
            <input type="number" id="duree" name="duree" min="1" value="15" required <?= fieldAttributes('duree', $formErrors) ?>>
                <?= fieldError('duree', $formErrors) ?>
        </div>
        <div class="form-group" style="justify-content: flex-end;">
            <button type="submit" class="btn btn-warning">+ Ajouter retard</button>
        </div>
    </form>
</div>
<?php endif; ?>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
