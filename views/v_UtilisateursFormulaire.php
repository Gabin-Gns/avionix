<!-- ─────────────────────────────────── -->
<!-- Formulaire des utilisateurs — Matei -->
<!-- ─────────────────────────────────── -->

<?php
// Permet de saisir le profil et les coordonnées du compte. En modification, un mot de passe vide conserve le précédent.
$formState = consumeForm('utilisateurs');
$formValues = array_replace($utilisateur ?? [], $formState['values']);
$formErrors = $formState['errors'];
?>
<?php require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $utilisateur ? 'Modifier l\'utilisateur' : 'Créer un utilisateur' ?></h2>
        <a href="index.php?uc=utilisateurs&action=liste" class="btn btn-outline btn-sm">&larr; Retour</a>
    </div>
    <form method="POST" action="index.php?uc=utilisateurs&action=enregistrer" class="form-stack">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="id_utilisateur" value="<?= (int)($formValues['id_utilisateur'] ?? 0) ?>">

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
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= e($formValues['email'] ?? '') ?>" required <?= fieldAttributes('email', $formErrors) ?>>
                <?= fieldError('email', $formErrors) ?>
            </div>
            <div class="form-group">
                <label for="profil">Profil *</label>
                <select id="profil" name="profil" <?= fieldAttributes('profil', $formErrors) ?>>
                    <?php foreach (['admin' => 'Administrateur', 'gestionnaire' => 'Gestionnaire', 'consultation' => 'Consultation'] as $val => $lib): ?>
                        <option value="<?= $val ?>" <?= (($formValues['profil'] ?? 'gestionnaire') === $val) ? 'selected' : '' ?>><?= $lib ?></option>
                    <?php endforeach; ?>
                </select>
                <?= fieldError('profil', $formErrors) ?>
            </div>
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Mot de passe <?= $utilisateur ? '(laisser vide pour conserver l\'actuel)' : '*' ?></label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" autocomplete="new-password" <?= $utilisateur ? '' : 'required' ?> <?= fieldAttributes('mot_de_passe', $formErrors) ?>>
            <?= fieldError('mot_de_passe', $formErrors) ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="index.php?uc=utilisateurs&action=liste" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
