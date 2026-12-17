<!-- ────────────────────────────────── -->
<!-- Gestion des modèles d’avion — Mael -->
<!-- ────────────────────────────────── -->

<?php
// Gère les modèles d’avion et leurs exigences par rôle. L’enregistrement groupe les deux écritures dans une transaction.

class ModeleController
{
    private ModeleModel $model;

    public function __construct()
    {
        $this->model = new ModeleModel();
    }

    public function liste(): void
    {
        $modeles = $this->model->getAll();
        foreach ($modeles as &$m) {
            $m['exigences'] = $this->model->getExigences((int)$m['id_modele']);
        }
        $pageTitle = 'Modèles d’avions';
        require __DIR__ . '/../views/v_ModelesListe.php';
    }

    public function formulaire(): void
    {
        if (!canEdit()) {
            redirect('modeles', 'liste');
        }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $modele = $id > 0 ? $this->model->getById($id) : null;
        if ($id > 0 && !$modele) {
            setFlash('warning', 'Élément introuvable.');
            redirect('modeles', 'liste');
        }
        $exigences = $this->model->getExigences($id);
        $pageTitle = $modele ? 'Modifier un modèle' : 'Nouveau modèle d\'avion';
        require __DIR__ . '/../views/v_ModelesFormulaire.php';
    }

    public function enregistrer(): void
    {
        if (!canEdit() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('modeles', 'liste');
        }

        $id = (int)($_POST['id_modele'] ?? 0);
        $libmodele = trim($_POST['libmodele'] ?? '');
        $nbsiege = (int)($_POST['nbsiege'] ?? 0);
        $exigences = (array)($_POST['exigences'] ?? []);

        if ($libmodele === '' || $nbsiege <= 0) {
            setFlash('danger', 'Libellé et nombre de sièges obligatoires.');
            redirect('modeles', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            if ($id > 0) {
                $this->model->update($id, $libmodele, $nbsiege);
                $this->model->saveExigences($id, $exigences);
                setFlash('success', 'Modèle et exigences équipage mis à jour.');
            } else {
                $newId = $this->model->create($libmodele, $nbsiege);
                $this->model->saveExigences($newId, $exigences);
                setFlash('success', 'Modèle créé avec ses exigences équipage.');
            }
            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log($e->getMessage());
            setFlash('danger', 'Enregistrement impossible. Vérifiez les informations et les références déjà utilisées.');
            redirect('modeles', 'formulaire', $id > 0 ? ['id'=>$id] : []);
            redirect('modeles', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        redirect('modeles', 'liste');
    }

    public function supprimer(): void
    {
        if (!canEdit()) {
            redirect('modeles', 'liste');
        }
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            try {
                $this->model->delete($id);
                setFlash('success', 'Modèle supprimé.');
            } catch (PDOException $e) {
                setFlash('danger', 'Suppression impossible : des avions utilisent encore ce modèle.');
            }
        }
        redirect('modeles', 'liste');
    }
}
