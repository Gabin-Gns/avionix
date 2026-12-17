<!-- ──────────────────────────────── -->
<!-- Données des utilisateurs — Matei -->
<!-- ──────────────────────────────── -->

<?php
// Lit les profils et hache les mots de passe avant écriture. Une modification sans nouveau mot de passe conserve le hachage existant.

class UtilisateurModel
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    // Authentifie un utilisateur à partir de son email.
    // Retourne un tableau normalisé ou false si le compte n'existe pas.
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_utilisateur AS id_utilisateur, nom, prenom, email, mot_de_passe, profil, date_creation
             FROM utilisateur
             WHERE LOWER(email) = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => strtolower(trim($email))]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur ? $this->formatUser($utilisateur) : false;
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_utilisateur AS id_utilisateur, nom, prenom, email, mot_de_passe, profil, date_creation
             FROM utilisateur
             WHERE id_utilisateur = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur ? $this->formatUser($utilisateur) : false;
    }

    public function getAll(): array
    {
        $sql = 'SELECT id_utilisateur AS id_utilisateur, nom, prenom, email, profil, date_creation
                FROM utilisateur
                ORDER BY nom ASC, prenom ASC';
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT *, id_utilisateur AS id_utilisateur FROM utilisateur WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(string $nom, string $prenom, string $email, string $motDePasse, string $profil = 'gestionnaire'): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, profil)
             VALUES (:nom, :prenom, :email, :mdp, :profil)'
        );
        $stmt->execute([
            'nom' => trim($nom),
            'prenom' => trim($prenom),
            'email' => strtolower(trim($email)),
            'mdp' => password_hash($motDePasse, PASSWORD_DEFAULT),
            'profil' => $this->normaliserProfil($profil),
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, string $nom, string $prenom, string $email, string $profil, ?string $motDePasse = null): bool
    {
        $sql = 'UPDATE utilisateur
                SET nom = :nom, prenom = :prenom, email = :email, profil = :profil';
        $params = [
            'id' => $id,
            'nom' => trim($nom),
            'prenom' => trim($prenom),
            'email' => strtolower(trim($email)),
            'profil' => $this->normaliserProfil($profil),
        ];

        if ($motDePasse !== null && $motDePasse !== '') {
            $sql .= ', mot_de_passe = :mdp';
            $params['mdp'] = password_hash($motDePasse, PASSWORD_DEFAULT);
        }

        $sql .= ' WHERE id_utilisateur = :id';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM utilisateur WHERE id_utilisateur = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function normaliserProfil(string $profil): string
    {
        return in_array($profil, ['admin', 'gestionnaire', 'consultation'], true)
            ? $profil
            : 'gestionnaire';
    }

    // Normalise les noms de colonnes pour la session et les vues.
    // `profil` est utilisé par isAdmin()/canEdit() et l'en-tête.
    private function formatUser(array $data): array
    {
        $id = (int)$data['id_utilisateur'];
        $profil = $data['profil'] ?? 'consultation';

        return [
            'id'             => $id,
            'id_utilisateur' => $id,
            'nom'            => $data['nom'],
            'prenom'         => $data['prenom'],
            'email'          => $data['email'],
            'mail'           => $data['email'],
            'mot_de_passe'   => $data['mot_de_passe'],
            'mdp'            => $data['mot_de_passe'],
            'password'       => $data['mot_de_passe'],
            'profil'         => $profil,
            'role'           => $profil,
            'date_creation'  => $data['date_creation'] ?? null,
        ];
    }
}
