<!-- ───────────────────────────────── -->
<!-- Point d’entrée et routage — Matei -->
<!-- ───────────────────────────────── -->

<?php
// Point d’entrée du MVC. Les paramètres uc et action choisissent le contrôleur et la méthode après les vérifications de session et de formulaire.
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Les noms des classes PHP restent descriptifs, les noms de fichiers suivent la convention c_ / m_.
spl_autoload_register(function (string $class): void {
    if (preg_match('/^([A-Z][A-Za-z0-9]*)Controller$/D', $class, $parts)) {
        $path = __DIR__ . '/controllers/c_' . $parts[1] . '.php';
    } elseif (preg_match('/^([A-Z][A-Za-z0-9]*)Model$/D', $class, $parts)) {
        $path = __DIR__ . '/models/m_' . $parts[1] . '.php';
    } else {
        return;
    }

    if (is_file($path)) {
        require_once $path;
    }
});


// ─── Matei — Paramètres de la requête ───
// Variables d'aiguillage (Trello : Schéma de navigation & Variables d'aiguillage)
$uc = $_GET['uc'] ?? null;
if (!is_string($uc) || $uc === '') {
    $uc = isAuthenticated() ? 'accueil' : 'auth';
}

$action = $_GET['action'] ?? null;
if (!is_string($action) || $action === '') {
    $action = $uc === 'auth' ? 'connexion' : 'index';
}


// ─── Matei — Contrôles d’accès ───
// Protection globale : toutes les UC sauf 'auth' exigent une session ouverte
if ($uc !== 'auth') {
    requireAuth();
}

// Les opérations d'écriture exigent une requête explicite et un jeton de session.
$mutations = ['verifier', 'deconnexion', 'enregistrer', 'supprimer', 'ajouterRetard', 'supprimerRetard', 'affecter', 'retirer', 'togglePresent'];
if (in_array($action, $mutations, true)) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Action disponible uniquement par formulaire.'); }
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrfToken(), $_POST['csrf'])) {
        http_response_code(403); exit('Session expirée. Rechargez le formulaire puis réessayez.');
    }
}

try {
    if ($action === 'enregistrer' && canEdit() && ($uc !== 'utilisateurs' || isAdmin())) {
        $errors = validateForm($uc, $_POST);
        if ($errors) {
            rememberForm($errors);
            setFlash('danger', 'Corrigez les champs indiqués. Vos informations ont été conservées.');
            $keys = ['avions'=>'id_avion', 'modeles'=>'id_modele', 'aeroports'=>'id_aeroport', 'mouvements'=>'id_mouvement', 'personnel'=>'id_personnel', 'utilisateurs'=>'id_utilisateur'];
            $id = (int)($_POST[$keys[$uc] ?? 'id'] ?? 0);
            redirect($uc, 'formulaire', $id > 0 ? ['id'=>$id] : []);
        }
    }

    
    // ─── Matei — Choix du contrôleur ───
    switch ($uc) {
        case 'auth':
            $controller = new AuthController();
            switch ($action) {
                case 'verifier':
                    $controller->verifier();
                    break;
                case 'deconnexion':
                    $controller->deconnexion();
                    break;
                case 'connexion':
                default:
                    $controller->connexion();
                    break;
            }
            break;

        case 'accueil':
            $controller = new AccueilController();
            $controller->index();
            break;

        case 'utilisateurs':
            $controller = new UtilisateurController();
            switch ($action) {
                case 'formulaire':
                    $controller->formulaire();
                    break;
                case 'enregistrer':
                    $controller->enregistrer();
                    break;
                case 'supprimer':
                    $controller->supprimer();
                    break;
                case 'liste':
                default:
                    $controller->liste();
                    break;
            }
            break;

        case 'avions':
            $controller = new AvionController();
            switch ($action) {
                case 'formulaire':
                    $controller->formulaire();
                    break;
                case 'enregistrer':
                    $controller->enregistrer();
                    break;
                case 'supprimer':
                    $controller->supprimer();
                    break;
                case 'liste':
                default:
                    $controller->liste();
                    break;
            }
            break;

        case 'modeles':
            $controller = new ModeleController();
            switch ($action) {
                case 'formulaire':
                    $controller->formulaire();
                    break;
                case 'enregistrer':
                    $controller->enregistrer();
                    break;
                case 'supprimer':
                    $controller->supprimer();
                    break;
                case 'liste':
                default:
                    $controller->liste();
                    break;
            }
            break;

        case 'aeroports':
            $controller = new AeroportController();
            switch ($action) {
                case 'formulaire':
                    $controller->formulaire();
                    break;
                case 'enregistrer':
                    $controller->enregistrer();
                    break;
                case 'supprimer':
                    $controller->supprimer();
                    break;
                case 'liste':
                default:
                    $controller->liste();
                    break;
            }
            break;

        case 'mouvements':
            $controller = new MouvementController();
            switch ($action) {
                case 'formulaire':
                    $controller->formulaire();
                    break;
                case 'enregistrer':
                    $controller->enregistrer();
                    break;
                case 'supprimer':
                    $controller->supprimer();
                    break;
                case 'ajouterRetard':
                    $controller->ajouterRetard();
                    break;
                case 'supprimerRetard':
                    $controller->supprimerRetard();
                    break;
                case 'liste':
                default:
                    $controller->liste();
                    break;
            }
            break;

        case 'personnel':
            $controller = new PersonnelController();
            switch ($action) {
                case 'formulaire':
                    $controller->formulaire();
                    break;
                case 'enregistrer':
                    $controller->enregistrer();
                    break;
                case 'supprimer':
                    $controller->supprimer();
                    break;
                case 'fichePnt':
                    $controller->fichePnt();
                    break;
                case 'fichePnc':
                    $controller->fichePnc();
                    break;
                case 'liste':
                default:
                    $controller->liste();
                    break;
            }
            break;

        case 'equipage':
            $controller = new EquipageController();
            switch ($action) {
                case 'affectation':
                    $controller->affectation();
                    break;
                case 'affecter':
                    $controller->affecter();
                    break;
                case 'retirer':
                    $controller->retirer();
                    break;
                case 'togglePresent':
                    $controller->togglePresent();
                    break;
                case 'listing':
                default:
                    $controller->listing();
                    break;
            }
            break;

        default:
            redirect('accueil', 'index');
    }
} catch (PDOException $e) {
    error_log('Avionix: ' . $e->getMessage());
    setFlash('danger', 'Opération impossible : vérifiez les références et les données liées. Aucune suppression des données liées ne sera effectuée.');
    redirect($uc, $uc === 'equipage' ? 'listing' : 'liste');
}
