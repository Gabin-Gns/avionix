<!-- ────────────────────────────────── -->
<!-- Validation des formulaires — Matei -->
<!-- ────────────────────────────────── -->


<?php
// ─── Matei — Conservation de la saisie et affichage des erreurs ───
// Valide les données reçues et permet de retrouver la saisie après une redirection. Le mot de passe n’est pas conservé.
function rememberForm(array $errors = []): void
{
    $values = $_POST;
    unset($values['csrf'], $values['mot_de_passe']);
    $_SESSION['form_input'] = ['uc' => $_GET['uc'] ?? '', 'values' => $values, 'errors' => $errors];
}

// La saisie est lue une seule fois et seulement dans la rubrique qui l’a enregistrée.
function consumeForm(string $uc): array
{
    $state = $_SESSION['form_input'] ?? [];
    unset($_SESSION['form_input']);
    return ($state['uc'] ?? '') === $uc ? $state : ['values' => [], 'errors' => []];
}

function fieldAttributes(string $name, array $errors): string
{
    return isset($errors[$name]) ? 'aria-invalid="true" aria-describedby="error-' . e($name) . '"' : '';
}

function fieldError(string $name, array $errors): string
{
    return isset($errors[$name]) ? '<p class="field-error" id="error-' . e($name) . '">' . e($errors[$name]) . '</p>' : '';
}


// ─── Matei — Contrôles par formulaire ───
// Les règles sont choisies par rubrique pour produire des erreurs associées à chaque champ.
function validateForm(string $uc, array $data): array
{
    $errors = [];
    $text = static fn(string $key): string => is_scalar($data[$key] ?? '') ? trim((string)($data[$key] ?? '')) : '';
    $required = [
        'avions' => ['codeinterne' => 50, 'numeroserie' => 50],
        'modeles' => ['libmodele' => 50],
        'aeroports' => ['nom' => 50],
        'personnel' => ['prenom' => 50, 'nom' => 50],
        'utilisateurs' => ['prenom' => 100, 'nom' => 100],
    ];
    foreach ($required[$uc] ?? [] as $key => $max) {
        if ($text($key) === '' || mb_strlen($text($key), 'UTF-8') > $max) $errors[$key] = "Renseignez ce champ (maximum $max caractères).";
    }
    $integer = static function(string $key, int $min, int $max = 2147483647) use (&$errors, $text): void {
        if (filter_var($text($key), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]) === false) {
            $errors[$key] = "Saisissez un nombre entier entre $min et $max.";
        }
    };
    if ($uc === 'avions') $integer('id_modele', 1);
    if ($uc === 'modeles') {
        $integer('nbsiege', 1);
        foreach ((array)($data['exigences'] ?? []) as $id => $number) {
            if (!ctype_digit((string)$id) || !is_scalar($number) || filter_var($number, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 20]]) === false) {
                $errors['exigences'] = 'Chaque effectif doit être compris entre 0 et 20.';
            }
        }
    }
    if ($uc === 'aeroports') {
        $integer('oaci', 1);
        if (!preg_match('/^[a-zA-Z]{3}$/', $text('iata'))) $errors['iata'] = 'Le code IATA contient exactement 3 lettres.';
        foreach (['latitude' => 90, 'longitude' => 180] as $key => $limit) {
            if (!is_numeric($text($key)) || abs((float)$text($key)) > $limit) $errors[$key] = "Saisissez une coordonnée entre -$limit et $limit.";
        }
    }
    if ($uc === 'personnel') {
        if (!preg_match('/^[0-9]{9,10}$/', $text('portable'))) $errors['portable'] = 'Saisissez 9 à 10 chiffres, sans espace.';
        if (!in_array($text('categorie'), ['PNT', 'PNC'], true)) $errors['categorie'] = 'Choisissez PNT ou PNC.';
        if ($text('categorie') === 'PNT') $integer('nbheurevol', 0);
    }
    if ($uc === 'utilisateurs') {
        if (!filter_var($text('email'), FILTER_VALIDATE_EMAIL) || strlen($text('email')) > 255) $errors['email'] = 'Saisissez une adresse email valide.';
        if (!in_array($text('profil'), ['admin', 'gestionnaire', 'consultation'], true)) $errors['profil'] = 'Choisissez un profil valide.';
        if ((!empty($data['mot_de_passe']) && strlen((string)$data['mot_de_passe']) < 8) || (empty($data['id_utilisateur']) && $text('mot_de_passe') === '')) $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($uc === 'mouvements') {
        foreach (['numerovol', 'distance', 'id_aeroport_depart', 'id_aeroport_arrivee', 'id_avion'] as $key) $integer($key, 1);
        $integer('nbpassagers', 0);
        if ($text('id_aeroport_depart') === $text('id_aeroport_arrivee')) $errors['id_aeroport_arrivee'] = 'Choisissez un aéroport différent du départ.';
        $dates = [];
        foreach (['dateHeuredepart', 'dateheurearrivee'] as $key) {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $text($key));
            if (!$date || $date->format('Y-m-d\TH:i') !== $text($key)) $errors[$key] = 'Renseignez une date et une heure valides.';
            else $dates[$key] = $date;
        }
        if (count($dates) === 2) {
            $seconds = $dates['dateheurearrivee']->getTimestamp() - $dates['dateHeuredepart']->getTimestamp();
            if ($seconds <= 0 || $seconds > 838 * 3600) $errors['dateheurearrivee'] = 'L’arrivée doit suivre le départ (durée maximale : 838 heures).';
        }
        if (!isset($errors['id_avion']) && !isset($errors['nbpassagers'])) {
            $avion = (new AvionModel())->getById((int)$text('id_avion'));
            if (!$avion) $errors['id_avion'] = 'Choisissez un avion existant.';
            elseif ((int)$text('nbpassagers') > (int)$avion['nbsiege']) $errors['nbpassagers'] = 'La capacité de cet avion est de ' . (int)$avion['nbsiege'] . ' passagers.';
        }
    }
    return $errors;
}
