<!-- ────────────────────────────── -->
<!-- Formulaire du personnel — Mael -->
<!-- ────────────────────────────── -->

<?php
// Adapte les champs à la catégorie : heures de vol pour le PNT, langues pour le PNC.
$formState = consumeForm('personnel');
$formValues = array_replace($membre ?? [], $formState['values']);
$formErrors = $formState['errors'];
?>
<?php require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $membre ? 'Modifier un membre du personnel' : 'Ajouter un membre du personnel' ?></h2>
        <a href="index.php?uc=personnel&action=liste" class="btn btn-outline btn-sm">&larr; Retour</a>
    </div>
    <form method="POST" action="index.php?uc=personnel&action=enregistrer" class="form-stack">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id_personnel" value="<?= (int)($formValues['id_personnel'] ?? 0) ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" value="<?= e($formValues['prenom'] ?? '') ?>" required <?= fieldAttributes('prenom', $formErrors) ?>>
                <?= fieldError('prenom', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" value="<?= e($formValues['nom'] ?? '') ?>" required <?= fieldAttributes('nom', $formErrors) ?>>
                <?= fieldError('nom', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="portable">Téléphone portable *</label>
                <input type="tel" inputmode="numeric" pattern="[0-9]{9,10}" maxlength="10" id="portable" name="portable" placeholder="0612345678" value="<?= e($formValues['portable'] ?? '') ?>" required <?= fieldAttributes('portable', $formErrors) ?>>
                <?= fieldError('portable', $formErrors) ?>
            </div>
        </div>

        <div class="form-group">
            <label for="categorie">Spécialisation *</label>
            <select id="categorie" name="categorie" onchange="togglePersonnelCategorie(this.value)" <?= fieldAttributes('categorie', $formErrors) ?>>
                <option value="PNT" <?= (($formValues['categorie'] ?? 'PNT') === 'PNT') ? 'selected' : '' ?>>PNT - Personnel Navigant Technique</option>
                <option value="PNC" <?= (($formValues['categorie'] ?? '') === 'PNC') ? 'selected' : '' ?>>PNC - Personnel Navigant Commercial</option>
            </select>
                <?= fieldError('categorie', $formErrors) ?>
        </div>

        <div id="bloc-pnt" class="fieldset-box">
            <div class="form-group">
                <label for="nbheurevol">Nombre d'heures de vol (PNT)</label>
                <input type="number" id="nbheurevol" name="nbheurevol" min="0" value="<?= (int)($formValues['nbheurevol'] ?? 0) ?>" <?= fieldAttributes('nbheurevol', $formErrors) ?>>
                <?= fieldError('nbheurevol', $formErrors) ?>
            </div>
        </div>

        <div id="bloc-pnc" class="fieldset-box" style="display: none;">
            <label>Langues parlées</label>
            <div class="checkbox-grid">
                <?php $selectedLangues = array_map('intval', $formValues['langues'] ?? $formValues['langues_ids'] ?? [1]); ?>
                <?php foreach ($langues as $l): ?>
                    <label class="checkbox-item">
                        <input type="checkbox" name="langues[]" value="<?= (int)$l['id_langue'] ?>"
                            <?= in_array((int)$l['id_langue'], $selectedLangues, true) ? 'checked' : '' ?>>
                        <?= e($l['liblangue']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="index.php?uc=personnel&action=liste" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    togglePersonnelCategorie(document.getElementById('categorie').value);
});
</script>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
