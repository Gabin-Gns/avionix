<!-- ─────────────────────────── -->
<!-- Gestion du personnel — Mael -->
<!-- ─────────────────────────── -->

<?php
// Gère les membres d’équipage et choisit la fiche PNT ou PNC selon la catégorie du personnel.

class PersonnelController
{
    private PersonnelModel $model;

    public function __construct()
    {
        $this->model = new PersonnelModel();
    }

    public function liste(): void
    {
        $personnels = $this->model->getAll();
        $pageTitle = 'Personnel';
        require __DIR__ . '/../views/v_PersonnelListe.php';
    }

    public function formulaire(): void
    {
        if (!canEdit()) {
            redirect('personnel', 'liste');
        }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $membre = $id > 0 ? $this->model->getById($id) : null;
        if ($id > 0 && !$membre) {
            setFlash('warning', 'Élément introuvable.');
            redirect('personnel', 'liste');
        }
        $langueModel = new LangueModel();
        $langues = $langueModel->getAll();
        $pageTitle = $membre ? 'Modifier un membre du personnel' : 'Ajouter un membre du personnel';
        require __DIR__ . '/../views/v_PersonnelFormulaire.php';
    }

    public function enregistrer(): void
    {
        if (!canEdit() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('personnel', 'liste');
        }

        $id = (int)($_POST['id_personnel'] ?? 0);
        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $portable = trim($_POST['portable'] ?? '');
        $categorie = ($_POST['categorie'] ?? '') === 'PNC' ? 'PNC' : 'PNT';
        $nbheurevol = (int)($_POST['nbheurevol'] ?? 0);
        $languesIds = array_values(array_unique(array_map('intval', (array)($_POST['langues'] ?? []))));

        if ($prenom === '' || $nom === '' || !preg_match('/^[0-9]{9,10}$/', $portable) || $nbheurevol < 0 || strlen($prenom) > 50 || strlen($nom) > 50) {
            setFlash('danger', 'Prénom, nom et téléphone portable sont obligatoires.');
            redirect('personnel', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        try {
            if ($id > 0) {
                $this->model->update($id, $prenom, $nom, $portable, $categorie, $nbheurevol, $languesIds);
                setFlash('success', 'Fiche personnel mise à jour.');
            } else {
                $this->model->create($prenom, $nom, $portable, $categorie, $nbheurevol, $languesIds);
                setFlash('success', 'Membre du personnel ajouté.');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            setFlash('danger', 'Enregistrement impossible. Vérifiez les informations et les références déjà utilisées.');
            redirect('personnel', 'formulaire', $id > 0 ? ['id'=>$id] : []);
            redirect('personnel', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        redirect('personnel', 'liste');
    }

    public function supprimer(): void
    {
        if (!canEdit()) {
            redirect('personnel', 'liste');
        }
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
            setFlash('success', 'Membre du personnel supprimé.');
        }
        redirect('personnel', 'liste');
    }

    // ─── Mael — Fiches du personnel navigant ───
    public function fichePnt(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $membre = $this->model->getById($id);
        if (!$membre || $membre['categorie'] !== 'PNT') {
            setFlash('danger', 'Fiche PNT introuvable.');
            redirect('personnel', 'liste');
        }
        $vols = $this->model->getHistoriqueVols($id);
        $pageTitle = 'Fiche PNT - ' . $membre['prenom'] . ' ' . $membre['nom'];
        require __DIR__ . '/../views/v_PersonnelFichePNT.php';
    }

    public function fichePnc(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $membre = $this->model->getById($id);
        if (!$membre || $membre['categorie'] !== 'PNC') {
            setFlash('danger', 'Fiche PNC introuvable.');
            redirect('personnel', 'liste');
        }
        $vols = $this->model->getHistoriqueVols($id);
        $pageTitle = 'Fiche PNC - ' . $membre['prenom'] . ' ' . $membre['nom'];
        require __DIR__ . '/../views/v_PersonnelFichePNC.php';
    }
}
