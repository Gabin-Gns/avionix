<!-- ───────────────────────────── -->
<!-- Gestion des aéroports — Gabin -->
<!-- ───────────────────────────── -->

<?php
// Gère la liste et le formulaire des aéroports. Le code IATA et les coordonnées sont contrôlés avant l’écriture.

class AeroportController
{
    private AeroportModel $model;

    public function __construct()
    {
        $this->model = new AeroportModel();
    }

    public function liste(): void
    {
        $aeroports = $this->model->getAll();
        $pageTitle = 'Aéroports';
        require __DIR__ . '/../views/v_AeroportsListe.php';
    }

    public function formulaire(): void
    {
        if (!canEdit()) {
            redirect('aeroports', 'liste');
        }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $aeroport = $id > 0 ? $this->model->getById($id) : null;
        if ($id > 0 && !$aeroport) {
            setFlash('warning', 'Élément introuvable.');
            redirect('aeroports', 'liste');
        }
        $pageTitle = $aeroport ? 'Modifier un aéroport' : 'Ajouter un aéroport';
        require __DIR__ . '/../views/v_AeroportsFormulaire.php';
    }

    public function enregistrer(): void
    {
        if (!canEdit() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('aeroports', 'liste');
        }

        $id = (int)($_POST['id_aeroport'] ?? 0);
        $oaci = trim($_POST['oaci'] ?? '');
        $iata = trim($_POST['iata'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $latitude = (float)($_POST['latitude'] ?? 0);
        $longitude = (float)($_POST['longitude'] ?? 0);

        if (!ctype_digit($oaci) || (int)$oaci <= 0 || !preg_match('/^[A-Za-z]{3}$/', $iata) || $nom === '' || strlen($nom) > 50 || !is_numeric($_POST['latitude'] ?? '') || !is_numeric($_POST['longitude'] ?? '') || abs($latitude) > 90 || abs($longitude) > 180) {
            setFlash('danger', 'Identifiant numérique positif, code IATA de 3 lettres, nom et coordonnées valides obligatoires.');
            redirect('aeroports', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        try {
            if ($id > 0) {
                $this->model->update($id, $oaci, $iata, $nom, $latitude, $longitude);
                setFlash('success', 'Aéroport mis à jour.');
            } else {
                $this->model->create($oaci, $iata, $nom, $latitude, $longitude);
                setFlash('success', 'Aéroport ajouté.');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            setFlash('danger', 'Enregistrement impossible. Vérifiez les informations et les références déjà utilisées.');
            redirect('aeroports', 'formulaire', $id > 0 ? ['id'=>$id] : []);
        }

        redirect('aeroports', 'liste');
    }

    public function supprimer(): void
    {
        if (!canEdit()) {
            redirect('aeroports', 'liste');
        }
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            try {
                $this->model->delete($id);
                setFlash('success', 'Aéroport supprimé.');
            } catch (PDOException $e) {
                setFlash('danger', 'Impossible de supprimer cet aéroport (lié à des vols existants).');
            }
        }
        redirect('aeroports', 'liste');
    }
}
