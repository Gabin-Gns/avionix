<!-- ─────────────────────── -->
<!-- Données des vols — Mael -->
<!-- ─────────────────────── -->

<?php
// Rassemble trajet, appareil et indicateurs du vol. La durée SQL de type TIME est présentée en minutes dans les vues.

class MouvementModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = 'SELECT mv.*, mv.id_mouvement AS id_mouvement, mv.id_avion AS id_avion, ROUND(TIME_TO_SEC(mv.dureevol) / 60) AS dureevol, mv.oaci_depart AS id_aeroport_depart, mv.oaci_arrivee AS id_aeroport_arrivee,
                       ad.iata AS iata_depart, ad.oaci AS oaci_depart, ad.nom AS nom_depart,
                       aa.iata AS iata_arrivee, aa.oaci AS oaci_arrivee, aa.nom AS nom_arrivee,
                       av.codeinterne AS avion_code, av.numeroserie AS avion_serie,
                       mo.id_modele AS id_modele, mo.libmodele, mo.nbsiege,
                       (SELECT COUNT(DISTINCT eq.id_personnel) FROM equipage eq WHERE eq.id_mouvement = mv.id_mouvement AND eq.present = 1) AS nb_equipage_assigne,
                       (SELECT COALESCE(SUM(ex.nombremaximum), 0) FROM exige ex WHERE ex.id_modele = mo.id_modele) AS nb_equipage_requis,
                       (SELECT COALESCE(SUM(r.duree), 0) FROM Retard r WHERE r.id_mouvement = mv.id_mouvement) AS total_retard
                FROM Mouvement mv
                INNER JOIN Aeroport ad ON mv.oaci_depart = ad.oaci
                INNER JOIN Aeroport aa ON mv.oaci_arrivee = aa.oaci
                LEFT JOIN Avion av ON mv.id_avion = av.id_avion
                LEFT JOIN modele mo ON av.id_modele = mo.id_modele
                ORDER BY mv.dateHeuredepart DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $sql = 'SELECT mv.*, mv.id_mouvement AS id_mouvement, mv.id_avion AS id_avion, ROUND(TIME_TO_SEC(mv.dureevol) / 60) AS dureevol, mv.oaci_depart AS id_aeroport_depart, mv.oaci_arrivee AS id_aeroport_arrivee,
                       ad.iata AS iata_depart, ad.oaci AS oaci_depart, ad.nom AS nom_depart,
                       aa.iata AS iata_arrivee, aa.oaci AS oaci_arrivee, aa.nom AS nom_arrivee,
                       av.codeinterne AS avion_code, av.numeroserie AS avion_serie,
                       mo.id_modele AS id_modele, mo.libmodele, mo.nbsiege
                FROM Mouvement mv
                INNER JOIN Aeroport ad ON mv.oaci_depart = ad.oaci
                INNER JOIN Aeroport aa ON mv.oaci_arrivee = aa.oaci
                LEFT JOIN Avion av ON mv.id_avion = av.id_avion
                LEFT JOIN modele mo ON av.id_modele = mo.id_modele
                WHERE mv.id_mouvement = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // La valeur reçue en minutes est convertie en TIME par MySQL lors de l’écriture.
    public function create(array $data): int
    {
        $sql = 'INSERT INTO Mouvement (numerovol, distance, nbpassagers, dateHeuredepart, dateheurearrivee, dureevol, oaci_depart, oaci_arrivee, id_avion)
                VALUES (:numerovol, :distance, :nbpassagers, :depart, :arrivee, SEC_TO_TIME(:dureevol * 60), :idDepart, :idArrivee, :idAvion)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'numerovol' => strtoupper(trim($data['numerovol'])),
            'distance' => (int)$data['distance'],
            'nbpassagers' => (int)$data['nbpassagers'],
            'depart' => $data['dateHeuredepart'],
            'arrivee' => $data['dateheurearrivee'],
            'dureevol' => (int)$data['dureevol'],
            'idDepart' => (int)$data['id_aeroport_depart'],
            'idArrivee' => (int)$data['id_aeroport_arrivee'],
            'idAvion' => !empty($data['id_avion']) ? (int)$data['id_avion'] : null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE Mouvement
                SET numerovol = :numerovol,
                    distance = :distance,
                    nbpassagers = :nbpassagers,
                    dateHeuredepart = :depart,
                    dateheurearrivee = :arrivee,
                    dureevol = SEC_TO_TIME(:dureevol * 60),
                    oaci_depart = :idDepart,
                    oaci_arrivee = :idArrivee,
                    id_avion = :idAvion
                WHERE id_mouvement = :id';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'numerovol' => strtoupper(trim($data['numerovol'])),
            'distance' => (int)$data['distance'],
            'nbpassagers' => (int)$data['nbpassagers'],
            'depart' => $data['dateHeuredepart'],
            'arrivee' => $data['dateheurearrivee'],
            'dureevol' => (int)$data['dureevol'],
            'idDepart' => (int)$data['id_aeroport_depart'],
            'idArrivee' => (int)$data['id_aeroport_arrivee'],
            'idAvion' => !empty($data['id_avion']) ? (int)$data['id_avion'] : null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM Mouvement WHERE id_mouvement = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM Mouvement')->fetchColumn();
    }

    public function getProchainsVols(int $limit = 5): array
    {
        $sql = 'SELECT mv.*, mv.id_mouvement AS id_mouvement, mv.id_avion AS id_avion, ROUND(TIME_TO_SEC(mv.dureevol) / 60) AS dureevol, mv.oaci_depart AS id_aeroport_depart, mv.oaci_arrivee AS id_aeroport_arrivee,
                       ad.iata AS iata_depart, aa.iata AS iata_arrivee,
                       av.codeinterne AS avion_code, mo.libmodele
                FROM Mouvement mv
                INNER JOIN Aeroport ad ON mv.oaci_depart = ad.oaci
                INNER JOIN Aeroport aa ON mv.oaci_arrivee = aa.oaci
                LEFT JOIN Avion av ON mv.id_avion = av.id_avion
                LEFT JOIN modele mo ON av.id_modele = mo.id_modele
                ORDER BY mv.dateHeuredepart DESC
                LIMIT :lim';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
