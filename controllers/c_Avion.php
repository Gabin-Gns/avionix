<!-- ───────────────────────── -->
<!-- Gestion des avions — Mael -->
<!-- ───────────────────────── -->

<?php
// Gère la flotte et charge les modèles disponibles pour que chaque avion puisse être rattaché à son modèle.

class AvionController
{
    private AvionModel $model;

    public function __construct()
    {
        $this->model = new AvionModel();
    }

    public function liste(): void
    {
        $avions = $this->model->getAll();
        $pageTitle = 'Flotte';
        require __DIR__ . '/../views/v_AvionsListe.php';
    }

    public function formulaire(): void
    {
        if (!canEdit()) {
            setFlash('danger', 'Droits insuffisants.');
            redirect('avions', 'liste');
        }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $avion = $id > 0 ? $this->model->getById($id) : null;
        if ($id > 0 && !$avion) {
            setFlash('warning', 'Élément introuvable.');
            redirect('avions', 'liste');
        }
        $modeleModel = new ModeleModel();
        $modeles = $modeleModel->getAll();
        $pageTitle = $avion ? 'Modifier un avion' : 'Ajouter un avion';
        require __DIR__ . '/../views/v_AvionsFormulaire.php';
    }

    public function enregistrer(): void
    {
        if (!canEdit() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('avions', 'liste');
        }

        $id = (int)($_POST['id_avion'] ?? 0);
        $numeroserie = trim($_POST['numeroserie'] ?? '');
        $codeinterne = trim($_POST['codeinterne'] ?? '');
        $idModele = (int)($_POST['id_modele'] ?? 0);

        if ($numeroserie === '' || $codeinterne === '' || $idModele <= 0) {
            setFlash('danger', 'Veuillez remplir tous les champs de l\'avion.');
            redirect('avions', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        try {
            if ($id > 0) {
                $this->model->update($id, $numeroserie, $codeinterne, $idModele);
                setFlash('success', 'Avion modifié avec succès.');
            } else {
                $this->model->create($numeroserie, $codeinterne, $idModele);
                setFlash('success', 'Avion ajouté à la flotte.');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            setFlash('danger', 'Enregistrement impossible. Vérifiez les informations et les références déjà utilisées.');
            redirect('avions', 'formulaire', $id > 0 ? ['id'=>$id] : []);
        }

        redirect('avions', 'liste');
    }

    public function supprimer(): void
    {
        if (!canEdit()) {
            redirect('avions', 'liste');
        }
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            try {
                $this->model->delete($id);
                setFlash('success', 'Avion supprimé de la flotte.');
            } catch (PDOException $e) {
                setFlash('danger', 'Impossible de supprimer cet avion (utilisé sur des vols).');
            }
        }
        redirect('avions', 'liste');
    }
}
