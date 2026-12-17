<!-- ─────────────────────── -->
<!-- Gestion des vols — Mael -->
<!-- ─────────────────────── -->

<?php
// Coordonne les vols, les aéroports, les avions et les retards. Les dates et la capacité sont contrôlées avant l’enregistrement.

class MouvementController
{
    private MouvementModel $model;

    public function __construct()
    {
        $this->model = new MouvementModel();
    }

    public function liste(): void
    {
        $mouvements = $this->model->getAll();
        $equipageModel = new EquipageModel();
        foreach ($mouvements as &$mv) {
            $mv['equipage_complet'] = $equipageModel->getCompositionEtVerification((int)$mv['id_mouvement'], $mv['id_modele'] ? (int)$mv['id_modele'] : null)['complet'];
        }
        unset($mv);
        $pageTitle = 'Mouvements';
        require __DIR__ . '/../views/v_MouvementsListe.php';
    }

    public function formulaire(): void
    {
        if (!canEdit()) {
            redirect('mouvements', 'liste');
        }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $mouvement = $id > 0 ? $this->model->getById($id) : null;
        if ($id > 0 && !$mouvement) {
            setFlash('warning', 'Élément introuvable.');
            redirect('mouvements', 'liste');
        }

        $aeroportModel = new AeroportModel();
        $avionModel = new AvionModel();
        $retardModel = new RetardModel();

        $aeroports = $aeroportModel->getAll();
        $avions = $avionModel->getAll();
        $retards = $id > 0 ? $retardModel->getByMouvement($id) : [];

        $pageTitle = $mouvement ? 'Modifier le vol ' . $mouvement['numerovol'] : 'Planifier un nouveau vol';
        require __DIR__ . '/../views/v_MouvementsFormulaire.php';
    }

    public function enregistrer(): void
    {
        if (!canEdit() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('mouvements', 'liste');
        }

        $id = (int)($_POST['id_mouvement'] ?? 0);
        $data = [
            'numerovol' => strtoupper(trim($_POST['numerovol'] ?? '')),
            'distance' => (int)($_POST['distance'] ?? 0),
            'nbpassagers' => (int)($_POST['nbpassagers'] ?? 0),
            'dateHeuredepart' => str_replace('T', ' ', trim($_POST['dateHeuredepart'] ?? '')),
            'dateheurearrivee' => str_replace('T', ' ', trim($_POST['dateheurearrivee'] ?? '')),
            'dureevol' => (int)($_POST['dureevol'] ?? 0),
            'id_aeroport_depart' => (int)($_POST['id_aeroport_depart'] ?? 0),
            'id_aeroport_arrivee' => (int)($_POST['id_aeroport_arrivee'] ?? 0),
            'id_avion' => !empty($_POST['id_avion']) ? (int)$_POST['id_avion'] : null,
        ];

        if ($data['numerovol'] === ''
            || $data['id_aeroport_depart'] <= 0
            || $data['id_aeroport_arrivee'] <= 0
            || $data['id_aeroport_depart'] === $data['id_aeroport_arrivee']) {
            setFlash('danger', 'Numéro de vol obligatoire et les aéroports de départ et d\'arrivée doivent être différents.');
            redirect('mouvements', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        $departTs = strtotime($data['dateHeuredepart']);
        $arriveeTs = strtotime($data['dateheurearrivee']);
        if ($departTs === false || $arriveeTs === false || $arriveeTs <= $departTs || $arriveeTs - $departTs > 838 * 3600) {
            setFlash('danger', 'Veuillez renseigner des dates valides (l\'arrivée doit être postérieure au départ).');
            redirect('mouvements', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        $data['dureevol'] = (int)round(($arriveeTs - $departTs) / 60);
        $avion = $data['id_avion'] ? (new AvionModel())->getById($data['id_avion']) : null;
        if (!ctype_digit($data['numerovol']) || (int)$data['numerovol'] <= 0 || (int)$data['numerovol'] > 2147483647
            || $data['distance'] <= 0 || $data['nbpassagers'] < 0 || !$avion
            || $data['nbpassagers'] > (int)$avion['nbsiege']) {
            setFlash('danger', 'Numéro de vol numérique positif, distance positive et avion adapté au nombre de passagers obligatoires.');
            redirect('mouvements', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        try {
            if ($id > 0) {
                $this->model->update($id, $data);
                setFlash('success', 'Vol mis à jour avec succès (avion affecté).');
            } else {
                $this->model->create($data);
                setFlash('success', 'Nouveau mouvement enregistré.');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            setFlash('danger', 'Enregistrement impossible. Vérifiez les informations et les références déjà utilisées.');
            redirect('mouvements', 'formulaire', $id > 0 ? ['id'=>$id] : []);
            redirect('mouvements', 'formulaire', $id > 0 ? ['id' => $id] : []);
        }

        redirect('mouvements', 'liste');
    }

    public function supprimer(): void
    {
        if (!canEdit()) {
            redirect('mouvements', 'liste');
        }
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
            setFlash('success', 'Mouvement supprimé.');
        }
        redirect('mouvements', 'liste');
    }

    // ─── Mael — Gestion des retards ───
    public function ajouterRetard(): void
    {
        if (!canEdit() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('mouvements', 'liste');
        }
        $idMouvement = (int)($_POST['id_mouvement'] ?? 0);
        $raison = trim($_POST['raison'] ?? '');
        $duree = (int)($_POST['duree'] ?? 0);

        if ($idMouvement > 0 && $raison !== '' && $duree > 0) {
            $retardModel = new RetardModel();
            $retardModel->create($idMouvement, $raison, $duree);
            setFlash('warning', 'Retard enregistré sur ce mouvement.');
        }
        redirect('mouvements', 'formulaire', ['id' => $idMouvement]);
    }

    public function supprimerRetard(): void
    {
        if (!canEdit()) {
            redirect('mouvements', 'liste');
        }
        $idRetard = (int)($_GET['idRetard'] ?? 0);
        $idMouvement = (int)($_GET['idMouvement'] ?? 0);
        if ($idRetard > 0) {
            $retardModel = new RetardModel();
            $retardModel->delete($idRetard);
            setFlash('success', 'Retard supprimé.');
        }
        redirect('mouvements', 'formulaire', ['id' => $idMouvement]);
    }
}
