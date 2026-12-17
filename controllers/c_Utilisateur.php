<!-- ──────────────────────────────── -->
<!-- Gestion des utilisateurs — Matei -->
<!-- ──────────────────────────────── -->

<?php
// Réserve la gestion des comptes aux administrateurs et protège le compte connecté contre sa propre suppression.

class UtilisateurController
{
    private UtilisateurModel $model;

    public function __construct()
    {
        if (!isAdmin()) {
            setFlash('danger', 'Accès réservé aux administrateurs.');
            redirect('accueil', 'index');
        }
        $this->model = new UtilisateurModel();
    }

    public function liste(): void
    {
        $utilisateurs = $this->model->getAll();
        $pageTitle = 'Utilisateurs';
        require __DIR__ . '/../views/v_UtilisateursListe.php';
    }

    public function formulaire(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $utilisateur = $id > 0 ? $this->model->getById($id) : null;
        if ($id > 0 && !$utilisateur) {
            setFlash('warning', 'Élément introuvable.');
            redirect('utilisateurs', 'liste');
        }
        $pageTitle = $utilisateur ? 'Modifier un utilisateur' : 'Nouvel utilisateur';
        require __DIR__ . '/../views/v_UtilisateursFormulaire.php';
    }

    public function enregistrer(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('utilisateurs', 'liste');
        }

        $id = (int)($_POST['id_utilisateur'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $profil = $_POST['profil'] ?? 'gestionnaire';
        $mdp = $_POST['mot_de_passe'] ?? '';

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($profil, ['admin', 'gestionnaire', 'consultation'], true) || ($mdp !== '' && strlen($mdp) < 8)) {
            setFlash('danger', 'Tous les champs obligatoires doivent être remplis.');
            redirect('utilisateurs', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        if ($id === (int)$_SESSION['user']['id_utilisateur'] && $profil !== 'admin') {
            setFlash('warning', 'Votre compte actif doit conserver son profil administrateur.');
            redirect('utilisateurs', 'formulaire', ['id' => $id]);
        }
        try {
            if ($id > 0) {
                $this->model->update($id, $nom, $prenom, $email, $profil, $mdp !== '' ? $mdp : null);
                setFlash('success', 'Utilisateur mis à jour avec succès.');
            } else {
                if ($mdp === '') {
                    setFlash('danger', 'Le mot de passe est obligatoire pour une création.');
                    redirect('utilisateurs', 'formulaire');
                }
                $this->model->create($nom, $prenom, $email, $mdp, $profil);
                setFlash('success', 'Utilisateur créé avec succès.');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            setFlash('danger', 'Enregistrement impossible. Vérifiez les informations et les références déjà utilisées.');
            redirect('utilisateurs', 'formulaire', $id > 0 ? ['id'=>$id] : []);
        }

        redirect('utilisateurs', 'liste');
    }

    public function supprimer(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id === (int)$_SESSION['user']['id_utilisateur']) {
            setFlash('warning', 'Vous ne pouvez pas supprimer votre propre compte actif.');
            redirect('utilisateurs', 'liste');
        }
        if ($id > 0) {
            $this->model->delete($id);
            setFlash('success', 'Utilisateur supprimé.');
        }
        redirect('utilisateurs', 'liste');
    }
}
