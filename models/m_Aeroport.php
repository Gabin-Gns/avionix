<!-- ───────────────────────────── -->
<!-- Données des aéroports — Gabin -->
<!-- ───────────────────────────── -->

<?php
// La clé oaci est exposée sous l’alias id_aeroport pour les vues. Les recherches et les écritures utilisent la colonne réelle.

class AeroportModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT OACI AS id_aeroport, OACI AS oaci, IATA AS iata, nom, latitude, longitude FROM Aeroport ORDER BY nom ASC');
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT OACI AS id_aeroport, OACI AS oaci, IATA AS iata, nom, latitude, longitude FROM Aeroport WHERE oaci = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $oaci, string $iata, string $nom, float $latitude, float $longitude): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO Aeroport (oaci, iata, nom, latitude, longitude) VALUES (:oaci, :iata, :nom, :lat, :lon)'
        );
        return $stmt->execute([
            'oaci' => (int)$oaci,
            'iata' => strtoupper(trim($iata)),
            'nom' => trim($nom),
            'lat' => $latitude,
            'lon' => $longitude,
        ]);
    }

    public function update(int $id, string $oaci, string $iata, string $nom, float $latitude, float $longitude): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE Aeroport SET iata = :iata, nom = :nom, latitude = :lat, longitude = :lon WHERE oaci = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'iata' => strtoupper(trim($iata)),
            'nom' => trim($nom),
            'lat' => $latitude,
            'lon' => $longitude,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM Aeroport WHERE oaci = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM Aeroport')->fetchColumn();
    }
}
