<!-- ────────────────────────── -->
<!-- Données des langues — Mael -->
<!-- ────────────────────────── -->

<?php
// Fournit le référentiel des langues, trié par libellé pour le formulaire du personnel.

class LangueModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array
    {
        return $this->pdo->query('SELECT *, id_langue AS id_langue FROM Langue ORDER BY liblangue ASC')->fetchAll();
    }
}
