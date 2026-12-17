<?php
// Configuration et session - Matei. Modèle pour une installation locale.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('APP_NAME', 'Avionix');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'avionix_test');
define('DB_USER', 'utilisateur_local');
define('DB_PASS', 'a_remplacer');
define('DB_CHARSET', 'utf8mb4');

require_once __DIR__ . '/form.php';


// ─── Matei — Affichage de texte dans une page HTML ───

// Les vues appellent e() avant d’insérer du texte dans le HTML.
// Exemple : si un nom contient « < », le navigateur affiche le caractère
// au lieu de l’interpréter comme le début d’une balise.
//
// ?string accepte une chaîne de caractères ou null.
// Le « : string » après les parenthèses indique que la fonction renvoie du texte.
function e(?string $value): string
{
    // (string) transforme notamment null en chaîne vide.
    // ENT_QUOTES demande aussi de convertir les apostrophes et les guillemets.
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


// ─── Matei — Redirection vers une page du site ───

// $uc désigne la rubrique à ouvrir, par exemple 'avions' ou 'utilisateurs'.
// $action désigne l’opération demandée. Si on l’omet, PHP utilise 'liste'.
// $params permet d’ajouter des informations, par exemple l’identifiant d’un avion.
//
// Exemple : redirect('avions', 'formulaire', ['id' => 3])
// redirige vers index.php?uc=avions&action=formulaire&id=3.
function redirect(string $uc, string $action = 'liste', array $params = []): void
{
    // Regroupe la rubrique, l’action et les éventuels paramètres supplémentaires.
    $query = array_merge(['uc' => $uc, 'action' => $action], $params);

    // http_build_query() transforme le tableau en paramètres d’URL.
    // L’en-tête HTTP Location indique au navigateur l’adresse à ouvrir.
    header('Location: index.php?' . http_build_query($query));

    // Arrête le script ici pour que le code de l’ancienne page ne continue pas.
    exit;
}


// ─── Matei — Messages temporaires après une action ───

// Un message « flash » sert à informer l’utilisateur sur la page suivante.
// Par exemple, après un enregistrement, le contrôleur peut préparer un message
// de succès, puis rediriger. La session transporte le message entre les deux pages.
function setFlash(string $type, string $message): void
{
    // $_SERVER['REQUEST_METHOD'] indique la méthode HTTP, par exemple GET ou POST.
    // $_GET['action'] lit l’action dans l’URL, même si le formulaire utilise POST.
    // « ?? '' » fournit une chaîne vide quand la clé est absente.
    //
    // Ce bloc particulier concerne les formulaires envoyés en POST
    // vers une URL contenant action=enregistrer.
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_GET['action'] ?? '') === 'enregistrer') {
        // En cas d’erreur, mémorise la saisie pour pouvoir remplir à nouveau
        // le formulaire. Le test évite d’écraser une saisie déjà sauvegardée.
        if ($type === 'danger' && !isset($_SESSION['form_input'])) rememberForm();

        // Si l’enregistrement a réussi, l’ancienne saisie peut être supprimée.
        if ($type === 'success') unset($_SESSION['form_input']);
    }

    // Conserve le type, qui sert à choisir le style visuel, et le texte à afficher.
    // Cette ligne s’exécute aussi pour les messages sans rapport avec un formulaire.
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// La page qui doit afficher le message appelle getFlash().
// « ?array » signifie que la fonction renvoie un tableau ou null.
function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        // Copie le message avant de le retirer de la session.
        $flash = $_SESSION['flash'];

        // Le supprimer à la lecture permet de l’afficher une seule fois.
        unset($_SESSION['flash']);

        return $flash;
    }

    // La page sait ainsi qu’elle n’a aucun message à afficher.
    return null;
}


// ─── Matei — Session et droits d’accès ───

// Vérifie si le site reconnaît un utilisateur connecté.
// $_SESSION['user'] contient les informations du compte.
// Le test exige à la fois la présence du compte et un identifiant non vide.
function isAuthenticated(): bool
{
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id_utilisateur']);
}

// À appeler avant de donner accès à une page réservée aux utilisateurs connectés.
function requireAuth(): void
{
    // Le signe « ! » inverse le résultat : on entre ici si la personne
    // n’est pas connectée.
    if (!isAuthenticated()) {
        // Prépare l’explication que la page de connexion pourra afficher.
        setFlash('warning', 'Veuillez vous connecter pour accéder à l\'application.');

        // Envoie le visiteur au formulaire de connexion.
        // redirect() appelle exit, donc la page protégée ne continue pas.
        redirect('auth', 'connexion');
    }
}

// C’est cette fonction que le menu appelle avec « if (isAdmin()) »
// avant d’ajouter l’onglet « Utilisateurs ».
//
// « && » signifie « et » : les deux conditions doivent être vraies.
// Le compte doit être connecté ET son profil doit être exactement 'admin'.
function isAdmin(): bool
{
    return isAuthenticated() && ($_SESSION['user']['profil'] ?? '') === 'admin';
}

// Détermine si la personne peut modifier les données.
// Le menu utilise notamment cette fonction pour le lien « Affectation équipage ».
function canEdit(): bool
{
    // Récupère le profil du compte, ou une chaîne vide si le profil est absent.
    $profil = $_SESSION['user']['profil'] ?? '';

    // in_array() vérifie si le profil figure dans la liste des profils autorisés.
    // Le troisième argument, true, impose une comparaison stricte.
    // Un gestionnaire connecté passe ce test, tout comme un administrateur.
    return isAuthenticated() && in_array($profil, ['admin', 'gestionnaire'], true);
}


// ─── Matei — Protection des formulaires par jeton CSRF ───

// Un jeton CSRF est une valeur imprévisible associée à la session.
// Avionix la place dans un champ caché des formulaires concernés.
// À la réception, index.php compare le jeton envoyé à celui de la session
// avant d’autoriser l’opération.
function csrfToken(): string
{
    // Au premier appel, random_bytes(32) génère 32 octets aléatoires.
    // bin2hex() les transforme en 64 caractères faciles à transmettre en HTML.
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

    // Aux appels suivants, les formulaires de cette session reçoivent le même jeton.
    return $_SESSION['csrf'];
}