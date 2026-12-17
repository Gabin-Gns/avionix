<!-- ──────────────────────────── -->
<!-- Gestion des équipages — Mael -->
<!-- ──────────────────────────── -->

<?php
// Prépare la composition d’un vol et traite les changements de membre, de rôle ou de présence selon les droits.

class EquipageController
{
    private EquipageModel $model;
    private MouvementModel $mouvementModel;

    public function __construct()
    {
        $this->model = new EquipageModel();
        $this->mouvementModel = new MouvementModel();
    }

    // Maquette : Listing équipage + Composition + Vérification au complet
    public function listing(): void
    {
        $mouvements = $this->mouvementModel->getAll();
        $idMouvement = isset($_GET['idMouvement']) ? (int)$_GET['idMouvement'] : (!empty($mouvements) ? (int)$mouvements[0]['id_mouvement'] : 0);

        $mouvement = $idMouvement > 0 ? $this->mouvementModel->getById($idMouvement) : null;
        $equipage = $mouvement ? $this->model->getByMouvement($idMouvement) : [];
        $verification = $mouvement
            ? $this->model->getCompositionEtVerification($idMouvement, $mouvement['id_modele'] ? (int)$mouvement['id_modele'] : null)
            : null;

        $pageTitle = 'Équipages';
        require __DIR__ . '/../views/v_EquipageListing.php';
    }

    // Maquette : Affectation équipage à un mouvement
    public function affectation(): void
    {
        if (!canEdit()) {
            redirect('equipage', 'listing');
        }

        $mouvements = $this->mouvementModel->getAll();
        $idMouvement = isset($_GET['idMouvement']) ? (int)$_GET['idMouvement'] : (!empty($mouvements) ? (int)$mouvements[0]['id_mouvement'] : 0);

        $mouvement = $idMouvement > 0 ? $this->mouvementModel->getById($idMouvement) : null;
        $equipage = $mouvement ? $this->model->getByMouvement($idMouvement) : [];
        $verification = $mouvement
            ? $this->model->getCompositionEtVerification($idMouvement, $mouvement['id_modele'] ? (int)$mouvement['id_modele'] : null)
            : null;

        $personnelModel = new PersonnelModel();
        $roleModel = new RoleModel();
        $personnels = $personnelModel->getAll();
        $roles = $roleModel->getAll();

        $pageTitle = 'Affectation de l\'équipage';
        require __DIR__ . '/../views/v_EquipageAffectation.php';
    }

    public function affecter(): void
    {
        if (!canEdit() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('equipage', 'listing');
        }

        $idMouvement = (int)($_POST['id_mouvement'] ?? 0);
        $idPersonnel = (int)($_POST['id_personnel'] ?? 0);
        $idRole = (int)($_POST['id_role'] ?? 0);
        $present = isset($_POST['present']) ? 1 : 0;

        if ($idMouvement > 0 && $idPersonnel > 0 && $idRole > 0) {
            $membre = (new PersonnelModel())->getById($idPersonnel);
            $role = array_values(array_filter((new RoleModel())->getAll(), fn($r) => (int)$r['id_role'] === $idRole));
            $technique = $role && in_array($role[0]['librole'], ['Pilote', 'Copilote', 'Technicien'], true);
            if (!$membre || !$role || $membre['categorie'] !== ($technique ? 'PNT' : 'PNC')) {
                setFlash('danger', 'Le rôle choisi ne correspond pas à la spécialisation du personnel.');
                redirect('equipage', 'affectation', ['idMouvement' => $idMouvement]);
            }
            $this->model->affecter($idMouvement, $idPersonnel, $idRole, $present);
            setFlash('success', 'Membre d\'équipage affecté au mouvement.');
        } else {
            setFlash('danger', 'Veuillez sélectionner un vol, un membre du personnel et un rôle.');
        }

        redirect('equipage', 'affectation', ['idMouvement' => $idMouvement]);
    }

    public function retirer(): void
    {
        if (!canEdit()) {
            redirect('equipage', 'listing');
        }
        $idMouvement = (int)($_GET['idMouvement'] ?? 0);
        $idPersonnel = (int)($_GET['idPersonnel'] ?? 0);
        $from = ($_GET['from'] ?? '') === 'affectation' ? 'affectation' : 'listing';

        if ($idMouvement > 0 && $idPersonnel > 0) {
            $this->model->retirer($idMouvement, $idPersonnel);
            setFlash('success', 'Membre retiré de l\'équipage.');
        }

        redirect('equipage', $from, ['idMouvement' => $idMouvement]);
    }

    public function togglePresent(): void
    {
        if (!canEdit()) {
            redirect('equipage', 'listing');
        }
        $idMouvement = (int)($_GET['idMouvement'] ?? 0);
        $idPersonnel = (int)($_GET['idPersonnel'] ?? 0);
        if ($idMouvement > 0 && $idPersonnel > 0) {
            $this->model->togglePresent($idMouvement, $idPersonnel);
            setFlash('info', 'Statut de présence mis à jour.');
        }
        redirect('equipage', 'listing', ['idMouvement' => $idMouvement]);
    }
}
