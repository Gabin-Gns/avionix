<!-- ──────────────────────── -->
<!-- Authentification — Matei -->
<!-- ──────────────────────── -->

<?php
// Gère la connexion et la déconnexion. Le mot de passe soumis est comparé au hachage stocké avec password_verify.

class AuthController
{
    public function connexion(): void
    {
        if (isAuthenticated()) {
            redirect('accueil', 'index');
        }
        $pageTitle = 'Connexion - Avionix';
        require __DIR__ . '/../views/v_AuthConnexion.php';
    }

    public function verifier(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('auth', 'connexion');
        }

        $email = trim($_POST['email'] ?? '');
        $mdp = $_POST['mot_de_passe'] ?? '';

        $model = new UtilisateurModel();
        $user = $model->findByEmail($email);

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            unset($user['mot_de_passe'], $user['mdp'], $user['password']);
            // Donne un nouvel identifiant à la session après authentification.
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            setFlash('success', 'Bienvenue sur Avionix, ' . $user['prenom'] . ' !');
            redirect('accueil', 'index');
        }

        setFlash('danger', 'Identifiants incorrects. Veuillez réessayer.');
        redirect('auth', 'connexion');
    }

    public function deconnexion(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
        setFlash('info', 'Vous avez été déconnecté.');
        redirect('auth', 'connexion');
    }
}
