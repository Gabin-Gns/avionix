<!-- ──────────────────────────── -->
<!-- Données des équipages — Mael -->
<!-- ──────────────────────────── -->

<?php
// Relie le personnel à un vol et à un rôle. Compare les effectifs présents aux exigences du modèle de l’avion.

class EquipageModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // Liste l'équipage attribué à un mouvement (Trello : Équipage attribué à un mouvement / Listing équipage)
    public function getByMouvement(int $idMouvement): array
    {
        $sql = 'SELECT eq.id_mouvement AS id_mouvement, eq.id_personnel AS id_personnel, eq.id_role AS id_role, eq.present,
                       p.prenom, p.nom, p.portable,
                       r.librole,
                       t.nbheurevol,
                       CASE
                           WHEN t.id_personnel IS NOT NULL THEN \'PNT\'
                           ELSE \'PNC\'
                       END AS categorie
                FROM equipage eq
                INNER JOIN Personnel p ON p.id_personnel = eq.id_personnel
                INNER JOIN Role r ON r.id_role = eq.id_role
                LEFT JOIN technique t ON t.id_personnel = p.id_personnel
                WHERE eq.id_mouvement = :idMvt
                ORDER BY r.id_role ASC, p.nom ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['idMvt' => $idMouvement]);
        return $stmt->fetchAll();
    }

    // ─── Mael — Effectifs du vol ───
    // Composition de l'équipage & Vérification de l'équipage au complet (Trello)
    // Compare les effectifs affectés par rôle avec exige.nombremaximum du modèle d'avion
    public function getCompositionEtVerification(int $idMouvement, ?int $idModele): array
    {
        if ($idModele === null) {
            return [
                'avion_affecte' => false,
                'complet' => false,
                'details' => [],
                'total_requis' => 0,
                'total_assigne' => 0,
            ];
        }

        $sql = 'SELECT r.id_role AS id_role, r.librole,
                       ex.nombremaximum AS requis,
                       COUNT(DISTINCT CASE WHEN eq.present = 1 THEN eq.id_personnel END) AS assigne
                FROM exige ex
                INNER JOIN Role r ON r.id_role = ex.id_role
                LEFT JOIN equipage eq ON eq.id_role = r.id_role AND eq.id_mouvement = :idMvt
                WHERE ex.id_modele = :idModele
                GROUP BY r.id_role, r.librole, ex.nombremaximum
                ORDER BY r.id_role ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'idMvt' => $idMouvement,
            'idModele' => $idModele,
        ]);
        $details = $stmt->fetchAll();

        $complet = count($details) > 0;
        $totalRequis = 0;
        $totalAssigne = 0;

        foreach ($details as &$d) {
            $d['requis'] = (int)$d['requis'];
            $d['assigne'] = (int)$d['assigne'];
            $d['manquant'] = max(0, $d['requis'] - $d['assigne']);
            $d['est_complet'] = ($d['assigne'] >= $d['requis']);
            if (!$d['est_complet']) {
                $complet = false;
            }
            $totalRequis += $d['requis'];
            $totalAssigne += $d['assigne'];
        }

        return [
            'avion_affecte' => true,
            'complet' => $complet,
            'details' => $details,
            'total_requis' => $totalRequis,
            'total_assigne' => $totalAssigne,
        ];
    }

    // Affecte un membre du personnel à un mouvement avec un rôle (Trello : Affectation équipage)
    public function affecter(int $idMouvement, int $idPersonnel, int $idRole, int $present = 1): bool
    {
        $this->pdo->beginTransaction();
        try {
        // Verrouille la ligne du vol pour sérialiser les réaffectations concurrentes sur ce vol.
        $lock = $this->pdo->prepare('SELECT id_mouvement FROM mouvement WHERE id_mouvement = :id FOR UPDATE');
        $lock->execute(['id' => $idMouvement]);
        $this->retirer($idMouvement, $idPersonnel);
        $sql = 'INSERT INTO equipage (id_mouvement, id_personnel, id_role, present)
                VALUES (:idMvt, :idPers, :idRole, :present)
                ON DUPLICATE KEY UPDATE id_role = :idRoleUpd, present = :presentUpd';
        $stmt = $this->pdo->prepare($sql);
        $ok = $stmt->execute([
            'idMvt' => $idMouvement,
            'idPers' => $idPersonnel,
            'idRole' => $idRole,
            'present' => $present,
            'idRoleUpd' => $idRole,
            'presentUpd' => $present,
        ]);
        $this->pdo->commit();
        return $ok;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function retirer(int $idMouvement, int $idPersonnel): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM equipage WHERE id_mouvement = :idMvt AND id_personnel = :idPers');
        return $stmt->execute([
            'idMvt' => $idMouvement,
            'idPers' => $idPersonnel,
        ]);
    }

    public function togglePresent(int $idMouvement, int $idPersonnel): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE equipage SET present = 1 - COALESCE(present, 0) WHERE id_mouvement = :idMvt AND id_personnel = :idPers'
        );
        return $stmt->execute([
            'idMvt' => $idMouvement,
            'idPers' => $idPersonnel,
        ]);
    }
}
