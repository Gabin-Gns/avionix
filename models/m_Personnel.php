<!-- ─────────────────────────── -->
<!-- Données du personnel — Mael -->
<!-- ─────────────────────────── -->

<?php
// Regroupe les données communes, les détails PNT ou PNC et l’historique des vols lié aux affectations.

class PersonnelModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = 'SELECT p.*, p.id_personnel AS id_personnel,
                       t.nbheurevol,
                       c.id_personnel AS is_commercial,
                       CASE
                           WHEN t.id_personnel IS NOT NULL THEN \'PNT\'
                           WHEN c.id_personnel IS NOT NULL THEN \'PNC\'
                           ELSE \'Non défini\'
                       END AS categorie,
                       GROUP_CONCAT(l.liblangue ORDER BY l.liblangue SEPARATOR \', \') AS langues
                FROM Personnel p
                LEFT JOIN technique t ON t.id_personnel = p.id_personnel
                LEFT JOIN Commercial c ON c.id_personnel = p.id_personnel
                LEFT JOIN parle pa ON pa.id_personnel = c.id_personnel
                LEFT JOIN Langue l ON l.id_langue = pa.id_langue
                GROUP BY p.id_personnel, p.prenom, p.nom, p.portable, t.nbheurevol, c.id_personnel
                ORDER BY p.nom ASC, p.prenom ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $sql = 'SELECT p.*, p.id_personnel AS id_personnel,
                       t.nbheurevol,
                       c.id_personnel AS is_commercial,
                       CASE
                           WHEN t.id_personnel IS NOT NULL THEN \'PNT\'
                           WHEN c.id_personnel IS NOT NULL THEN \'PNC\'
                           ELSE \'Non défini\'
                       END AS categorie
                FROM Personnel p
                LEFT JOIN technique t ON t.id_personnel = p.id_personnel
                LEFT JOIN Commercial c ON c.id_personnel = p.id_personnel
                WHERE p.id_personnel = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        // Récupérer les langues si PNC
        $stmtLang = $this->pdo->prepare(
            'SELECT l.id_langue AS id_langue, l.liblangue
             FROM parle pa
             INNER JOIN Langue l ON l.id_langue = pa.id_langue
             WHERE pa.id_personnel = :id
             ORDER BY l.liblangue'
        );
        $stmtLang->execute(['id' => $id]);
        $row['langues_list'] = $stmtLang->fetchAll();
        $row['langues_ids'] = array_map('intval', array_column($row['langues_list'], 'id_langue'));

        return $row;
    }

    public function create(string $prenom, string $nom, string $portable, string $categorie, int $nbheurevol = 0, array $languesIds = []): int
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('INSERT INTO Personnel (prenom, nom, portable) VALUES (:prenom, :nom, :portable)');
            $stmt->execute([
                'prenom' => trim($prenom),
                'nom' => strtoupper(trim($nom)),
                'portable' => trim($portable),
            ]);
            $idPersonnel = (int)$this->pdo->lastInsertId();

            if ($categorie === 'PNT') {
                $stmtPnt = $this->pdo->prepare('INSERT INTO technique (id_personnel, nbheurevol) VALUES (:id, :heures)');
                $stmtPnt->execute(['id' => $idPersonnel, 'heures' => max(0, $nbheurevol)]);
            } else {
                $stmtPnc = $this->pdo->prepare('INSERT INTO Commercial (id_personnel) VALUES (:id)');
                $stmtPnc->execute(['id' => $idPersonnel]);

                $stmtParle = $this->pdo->prepare('INSERT INTO parle (id_personnel, id_langue) VALUES (:idP, :idL)');
                foreach ($languesIds as $idLangue) {
                    $stmtParle->execute(['idP' => $idPersonnel, 'idL' => (int)$idLangue]);
                }
            }

            $this->pdo->commit();
            return $idPersonnel;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function update(int $id, string $prenom, string $nom, string $portable, string $categorie, int $nbheurevol = 0, array $languesIds = []): void
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('UPDATE Personnel SET prenom = :prenom, nom = :nom, portable = :portable WHERE id_personnel = :id');
            $stmt->execute([
                'id' => $id,
                'prenom' => trim($prenom),
                'nom' => strtoupper(trim($nom)),
                'portable' => trim($portable),
            ]);

            // Nettoyer anciennes spécialisations et langues associées
            $this->pdo->prepare('DELETE FROM parle WHERE id_personnel = :id')->execute(['id' => $id]);
            $this->pdo->prepare('DELETE FROM Commercial WHERE id_personnel = :id')->execute(['id' => $id]);
            $this->pdo->prepare('DELETE FROM technique WHERE id_personnel = :id')->execute(['id' => $id]);

            if ($categorie === 'PNT') {
                $stmtPnt = $this->pdo->prepare('INSERT INTO technique (id_personnel, nbheurevol) VALUES (:id, :heures)');
                $stmtPnt->execute(['id' => $id, 'heures' => max(0, $nbheurevol)]);
            } else {
                $stmtPnc = $this->pdo->prepare('INSERT INTO Commercial (id_personnel) VALUES (:id)');
                $stmtPnc->execute(['id' => $id]);

                $stmtParle = $this->pdo->prepare('INSERT INTO parle (id_personnel, id_langue) VALUES (:idP, :idL)');
                foreach ($languesIds as $idLangue) {
                    $stmtParle->execute(['idP' => $id, 'idL' => (int)$idLangue]);
                }
            }

            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $this->pdo->beginTransaction();
        try {
            // Refuse la suppression lorsque la personne figure encore dans un équipage.
            $check = $this->pdo->prepare('SELECT COUNT(*) FROM equipage WHERE id_personnel = :id');
            $check->execute(['id' => $id]);
            if ($check->fetchColumn()) throw new PDOException('Personnel affecté à un vol.');
            foreach (['parle', 'commercial', 'technique', 'personnel'] as $table) {
                $this->pdo->prepare("DELETE FROM $table WHERE id_personnel = :id")->execute(['id' => $id]);
            }
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // ─── Mael — Historique des vols ───
    public function getHistoriqueVols(int $idPersonnel): array
    {
        $sql = 'SELECT mv.*, mv.id_mouvement AS id_mouvement, mv.id_avion AS id_avion, ROUND(TIME_TO_SEC(mv.dureevol) / 60) AS dureevol, r.librole, eq.present,
                       ad.iata AS iata_depart, aa.iata AS iata_arrivee
                FROM equipage eq
                INNER JOIN Mouvement mv ON mv.id_mouvement = eq.id_mouvement
                INNER JOIN Role r ON r.id_role = eq.id_role
                INNER JOIN Aeroport ad ON mv.oaci_depart = ad.oaci
                INNER JOIN Aeroport aa ON mv.oaci_arrivee = aa.oaci
                WHERE eq.id_personnel = :id
                ORDER BY mv.dateHeuredepart DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $idPersonnel]);
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM Personnel')->fetchColumn();
    }
}
