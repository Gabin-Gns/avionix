<!-- ────────────────────────────────── -->
<!-- Données des modèles d’avion — Mael -->
<!-- ────────────────────────────────── -->

<?php
// Charge les fiches des modèles, leur nombre d’avions et les effectifs attendus par rôle.

class ModeleModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = 'SELECT m.*, m.id_modele AS id_modele, COUNT(a.id_avion) AS nb_avions
                FROM modele m
                LEFT JOIN Avion a ON a.id_modele = m.id_modele
                GROUP BY m.id_modele
                ORDER BY m.libmodele ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT *, id_modele AS id_modele FROM modele WHERE id_modele = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $libmodele, int $nbsiege): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO modele (libmodele, nbsiege) VALUES (:lib, :sieges)');
        $stmt->execute([
            'lib' => trim($libmodele),
            'sieges' => $nbsiege,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, string $libmodele, int $nbsiege): bool
    {
        $stmt = $this->pdo->prepare('UPDATE modele SET libmodele = :lib, nbsiege = :sieges WHERE id_modele = :id');
        return $stmt->execute([
            'id' => $id,
            'lib' => trim($libmodele),
            'sieges' => $nbsiege,
        ]);
    }

    public function delete(int $id): bool
    {
        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare('DELETE FROM exige WHERE id_modele = :id')->execute(['id' => $id]);
            $stmt = $this->pdo->prepare('DELETE FROM modele WHERE id_modele = :id');
            $ok = $stmt->execute(['id' => $id]);
            $this->pdo->commit();
            return $ok;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // ─── Mael — Effectifs par rôle ───
    // Récupère les exigences équipage (table exige) pour un modèle donné
    public function getExigences(int $idModele): array
    {
        $sql = 'SELECT r.id_role AS id_role, r.librole, COALESCE(e.nombremaximum, 0) AS nombremaximum
                FROM Role r
                LEFT JOIN exige e ON e.id_role = r.id_role AND e.id_modele = :idModele
                ORDER BY r.id_role ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['idModele' => $idModele]);
        return $stmt->fetchAll();
    }

    // Enregistre les exigences équipage d'un modèle (nombremaximum par rôle)
    public function saveExigences(int $idModele, array $exigencesParRole): void
    {
        $del = $this->pdo->prepare('DELETE FROM exige WHERE id_modele = :idModele');
        $del->execute(['idModele' => $idModele]);

        $ins = $this->pdo->prepare('INSERT INTO exige (id_modele, id_role, nombremaximum) VALUES (:idModele, :idRole, :max)');
        foreach ($exigencesParRole as $idRole => $nbMax) {
            $nbMax = (int)$nbMax;
            if ($nbMax > 0) {
                $ins->execute([
                    'idModele' => $idModele,
                    'idRole' => (int)$idRole,
                    'max' => $nbMax,
                ]);
            }
        }
    }
}
