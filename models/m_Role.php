<!-- ──────────────────────── -->
<!-- Données des rôles — Mael -->
<!-- ──────────────────────── -->

<?php
// Fournit les rôles disponibles pour les formulaires d’équipage et les exigences des modèles.

class RoleModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array
    {
        return $this->pdo->query('SELECT *, id_role AS id_role FROM Role ORDER BY id_role ASC')->fetchAll();
    }
}
