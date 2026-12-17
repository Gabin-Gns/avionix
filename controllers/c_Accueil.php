<!-- ────────────────────────────────────── -->
<!-- Préparation du tableau de bord — Gabin -->
<!-- ────────────────────────────────────── -->

<?php
// Ce contrôleur s’occupe de la page d’accueil d’Avionix.
class AccueilController
{
    // index.php appelle cette méthode quand l’utilisateur ouvre le tableau de bord.
    // « public » permet de l’appeler depuis index.php.
    // « void » indique que la méthode ne renvoie aucune valeur avec return.
    public function index(): void
    {
        // ─── Gabin — Accès aux modèles ───

        // « new » crée un objet. Chaque objet donne accès aux méthodes
        // du modèle correspondant. Par exemple, $avionModel permet
        // d’appeler les méthodes qui concernent les avions de la flotte.
        $avionModel = new AvionModel();
        $aeroportModel = new AeroportModel();
        $mouvementModel = new MouvementModel();
        $personnelModel = new PersonnelModel();

        // ─── Gabin — Compteurs du tableau de bord ───

        // $stats est un tableau associatif : chaque total est rangé sous un nom.
        // Par exemple, $avionModel->countAll() demande au modèle de compter
        // les avions en base. Le résultat est accessible avec $stats['avions'].
        // La flèche « -> » appelle la méthode ; « => » associe le nom au résultat.
        $stats = [
            'avions' => $avionModel->countAll(),
            'aeroports' => $aeroportModel->countAll(),
            'mouvements' => $mouvementModel->countAll(),
            'personnel' => $personnelModel->countAll(),
        ];

        // ─── Gabin — Vols et affichage de la page ───

        // On réutilise le modèle des mouvements pour obtenir une liste de vols.
        // Le nombre 6 fixe le maximum de vols à présenter sur le tableau de bord.
        $prochainsVols = $mouvementModel->getProchainsVols(6);

        // Ce titre sera disponible pour l’en-tête de la page.
        $pageTitle = 'Tableau de bord';

        // __DIR__ désigne le dossier de ce fichier, donc « controllers ».
        // « ../ » remonte à la racine d’Avionix, puis le chemin entre dans « views ».
        // require exécute la vue ici : elle peut donc utiliser directement
        // $stats, $prochainsVols et $pageTitle pour construire la page HTML.
        require __DIR__ . '/../views/v_Accueil.php';
    }
}