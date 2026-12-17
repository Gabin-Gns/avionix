<!-- ───────────────────────────────────── -->
<!-- Formulaire des modèles d’avion — Mael -->
<!-- ───────────────────────────────────── -->

<?php
// Renseigne les caractéristiques du modèle et ses effectifs par rôle. Les champs d’effectif sont indexés par identifiant de rôle.
$formState = consumeForm('modeles');
$formValues = array_replace($modele ?? [], $formState['values']);
$formErrors = $formState['errors'];
?>
<?php require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $modele ? 'Modifier un modèle' : 'Créer un modèle d\'avion' ?></h2>
        <a href="index.php?uc=modeles&action=liste" class="btn btn-outline btn-sm">&larr; Retour</a>
    </div>
    <form method="POST" action="index.php?uc=modeles&action=enregistrer" class="form-stack">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id_modele" value="<?= (int)($formValues['id_modele'] ?? 0) ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="libmodele">Libellé du modèle *</label>
                <input type="text" id="libmodele" name="libmodele" placeholder="Ex: Airbus A321XLR" value="<?= e($formValues['libmodele'] ?? '') ?>" required <?= fieldAttributes('libmodele', $formErrors) ?>>
                <?= fieldError('libmodele', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="nbsiege">Nombre de sièges *</label>
                <input type="number" id="nbsiege" name="nbsiege" min="1" value="<?= (int)($formValues['nbsiege'] ?? 180) ?>" required <?= fieldAttributes('nbsiege', $formErrors) ?>>
                <?= fieldError('nbsiege', $formErrors) ?>
            </div>
        </div>

        <fieldset class="fieldset-box">
            <legend>Exigences équipage par rôle </legend>
            <?= fieldError('exigences', $formErrors) ?>
            <div class="form-row">
                <?php foreach ($exigences as $ex): ?>
                <div class="form-group">
                    <label for="role_<?= (int)$ex['id_role'] ?>"><?= e($ex['librole']) ?></label>
                    <input type="number" id="role_<?= (int)$ex['id_role'] ?>" name="exigences[<?= (int)$ex['id_role'] ?>]" min="0" max="20" value="<?= (int)($formValues['exigences'][$ex['id_role']] ?? $ex['nombremaximum']) ?>">
                </div>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="index.php?uc=modeles&action=liste" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
