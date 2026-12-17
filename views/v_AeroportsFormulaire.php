<!-- ──────────────────────────────── -->
<!-- Formulaire des aéroports — Gabin -->
<!-- ──────────────────────────────── -->

<?php
// Réutilise les mêmes champs en création et en modification. Après un refus, la saisie précédente complète les valeurs du formulaire.
$formState = consumeForm('aeroports');
$formValues = array_replace($aeroport ?? [], $formState['values']);
$formErrors = $formState['errors'];
?>
<?php require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $aeroport ? 'Formulaire aéroport (Modification)' : 'Formulaire aéroport (Ajout)' ?></h2>
        <a href="index.php?uc=aeroports&action=liste" class="btn btn-outline btn-sm">&larr; Retour à la liste</a>
    </div>
    <form method="POST" action="index.php?uc=aeroports&action=enregistrer" class="form-stack">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id_aeroport" value="<?= (int)($formValues['id_aeroport'] ?? 0) ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="oaci">Identifiant aéroport (OACI) *</label>
                <input type="number" id="oaci" name="oaci" min="1" placeholder="Ex : 7" <?= $aeroport ? 'readonly' : '' ?> value="<?= e($formValues['oaci'] ?? '') ?>" required <?= fieldAttributes('oaci', $formErrors) ?>>
                <?= fieldError('oaci', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="iata">Code IATA (3 lettres) *</label>
                <input type="text" id="iata" name="iata" maxlength="3" placeholder="Ex: NTE" value="<?= e($formValues['iata'] ?? '') ?>" required <?= fieldAttributes('iata', $formErrors) ?>>
                <?= fieldError('iata', $formErrors) ?>
            </div>
        </div>

        <div class="form-group">
            <label for="nom">Nom de l'aéroport *</label>
            <input type="text" id="nom" name="nom" placeholder="Ex: Nantes Atlantique" value="<?= e($formValues['nom'] ?? '') ?>" required <?= fieldAttributes('nom', $formErrors) ?>>
                <?= fieldError('nom', $formErrors) ?>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="latitude">Latitude *</label>
                <input type="number" step="0.000001" min="-90" max="90" id="latitude" name="latitude" placeholder="47.153194" value="<?= e((string)($formValues['latitude'] ?? '')) ?>" required <?= fieldAttributes('latitude', $formErrors) ?>>
                <?= fieldError('latitude', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="longitude">Longitude *</label>
                <input type="number" step="0.000001" min="-180" max="180" id="longitude" name="longitude" placeholder="-1.610722" value="<?= e((string)($formValues['longitude'] ?? '')) ?>" required <?= fieldAttributes('longitude', $formErrors) ?>>
                <?= fieldError('longitude', $formErrors) ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer l'aéroport</button>
            <a href="index.php?uc=aeroports&action=liste" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
