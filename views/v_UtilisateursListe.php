<!-- ────────────────────────────── -->
<!-- Liste des utilisateurs — Matei -->
<!-- ────────────────────────────── -->

<?php
// Présente les comptes et leurs profils. Les demandes de suppression utilisent un formulaire POST muni d’un jeton CSRF.
require __DIR__ . '/v_LayoutHeader.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Liste des utilisateurs (CRUD)</h2>
        <a href="index.php?uc=utilisateurs&action=formulaire" class="btn btn-primary">+ Nouvel utilisateur</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Profil</th>
                    <th>Création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                <tr>
                    <td>#<?= (int)$u['id_utilisateur'] ?></td>
                    <td><strong><?= e($u['nom']) ?></strong></td>
                    <td><?= e($u['prenom']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge badge-info"><?= e(strtoupper($u['profil'])) ?></span></td>
                    <td><?= e(date('d/m/Y', strtotime($u['date_creation']))) ?></td>
                    <td class="actions-cell">
                        <a href="index.php?uc=utilisateurs&action=formulaire&id=<?= (int)$u['id_utilisateur'] ?>" class="btn btn-outline btn-sm">Modifier</a>
                        <form method="POST" action="index.php?uc=utilisateurs&action=supprimer&id=<?= (int)$u['id_utilisateur'] ?>" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>"><button type="submit" class="btn btn-danger btn-sm" >Supprimer</button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/v_LayoutFooter.php'; ?>
