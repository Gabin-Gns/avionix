<!-- ────────────────────────── -->
<!-- Données des retards — Mael -->
<!-- ────────────────────────── -->

<?php
// Lit et modifie les retards associés à un mouvement. La durée de chaque retard est exprimée en minutes.

class RetardModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getByMouvement(int $idMouvement): array
    {
        $stmt = $this->pdo->prepare('SELECT *, id_retard AS id_retard, id_mouvement AS id_mouvement FROM Retard WHERE id_mouvement = :id ORDER BY id_retard ASC');
        $stmt->execute(['id' => $idMouvement]);
        return $stmt->fetchAll();
    }

    public function create(int $idMouvement, string $raison, int $duree): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO Retard (raison, duree, id_mouvement) VALUES (:raison, :duree, :idMvt)');
        return $stmt->execute([
            'raison' => trim($raison),
            'duree' => $duree,
            'idMvt' => $idMouvement,
        ]);
    }

    public function delete(int $idRetard): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM Retard WHERE id_retard = :id');
        return $stmt->execute(['id' => $idRetard]);
    }
}
