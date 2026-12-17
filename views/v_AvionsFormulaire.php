<!-- ──────────────────────────── -->
<!-- Formulaire des avions — Mael -->
<!-- ──────────────────────────── -->

<?php
// Propose les modèles disponibles et présélectionne le modèle existant lors de la modification d’un avion.
$formState = consumeForm('avions');
$formValues = array_replace($avion ?? [], $formState['values']);
$formErrors = $formState['errors'];
?>
<?php require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $avion ? 'Formulaire avion (Modification)' : 'Formulaire avion (Ajout)' ?></h2>
        <a href="index.php?uc=avions&action=liste" class="btn btn-outline btn-sm">&larr; Retour à la liste</a>
    </div>
    <form method="POST" action="index.php?uc=avions&action=enregistrer" class="form-stack">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id_avion" value="<?= (int)($formValues['id_avion'] ?? 0) ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="codeinterne">Code interne (Immatriculation) *</label>
                <input type="text" id="codeinterne" name="codeinterne" placeholder="Ex: AVX-320C" value="<?= e($formValues['codeinterne'] ?? '') ?>" required <?= fieldAttributes('codeinterne', $formErrors) ?>>
                <?= fieldError('codeinterne', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="numeroserie">Numéro de série *</label>
                <input type="text" id="numeroserie" name="numeroserie" placeholder="Ex: MSN-9120" value="<?= e($formValues['numeroserie'] ?? '') ?>" required <?= fieldAttributes('numeroserie', $formErrors) ?>>
                <?= fieldError('numeroserie', $formErrors) ?>
            </div>
        </div>

        <div class="form-group">
            <label for="id_modele">Modèle d'avion *</label>
            <select id="id_modele" name="id_modele" required <?= fieldAttributes('id_modele', $formErrors) ?>>
                <option value="">-- Sélectionner un modèle --</option>
                <?php foreach ($modeles as $m): ?>
                    <option value="<?= (int)$m['id_modele'] ?>" <?= ((int)($formValues['id_modele'] ?? 0) === (int)$m['id_modele']) ? 'selected' : '' ?>>
                        <?= e($m['libmodele']) ?> (<?= (int)$m['nbsiege'] ?> sièges)
                    </option>
                <?php endforeach; ?>
            </select>
                <?= fieldError('id_modele', $formErrors) ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer l'avion</button>
            <a href="index.php?uc=avions&action=liste" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
