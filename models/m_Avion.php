<!-- ───────────────────────── -->
<!-- Données des avions — Mael -->
<!-- ───────────────────────── -->

<?php
// Joint les avions à leur modèle pour afficher le type d’appareil et le nombre de sièges dans la flotte.

class AvionModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = 'SELECT a.*, a.id_avion AS id_avion, a.id_modele AS id_modele, m.libmodele, m.nbsiege
                FROM Avion a
                INNER JOIN modele m ON a.id_modele = m.id_modele
                ORDER BY a.codeinterne ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $sql = 'SELECT a.*, a.id_avion AS id_avion, a.id_modele AS id_modele, m.libmodele, m.nbsiege
                FROM Avion a
                INNER JOIN modele m ON a.id_modele = m.id_modele
                WHERE a.id_avion = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $numeroserie, string $codeinterne, int $idModele): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO Avion (numeroserie, codeinterne, id_modele) VALUES (:serie, :code, :modele)'
        );
        return $stmt->execute([
            'serie' => strtoupper(trim($numeroserie)),
            'code' => strtoupper(trim($codeinterne)),
            'modele' => $idModele,
        ]);
    }

    public function update(int $id, string $numeroserie, string $codeinterne, int $idModele): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE Avion SET numeroserie = :serie, codeinterne = :code, id_modele = :modele WHERE id_avion = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'serie' => strtoupper(trim($numeroserie)),
            'code' => strtoupper(trim($codeinterne)),
            'modele' => $idModele,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM Avion WHERE id_avion = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM Avion')->fetchColumn();
    }
}
