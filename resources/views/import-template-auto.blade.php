@php
    $routeName = request()->route()?->getName();
    $resource = \Illuminate\Support\Str::before($routeName ?? '', '.');

    $presets = [
        'actions' => [
            'title' => 'Modele de table import - actions',
            'description' => 'Le programme doit deja exister et etre renseigne par son code.',
            'columns' => ['programme_code', 'code', 'libelle'],
            'example' => ['P001', 'AC001', 'Action prioritaire'],
            'formats' => ['xlsx', 'csv'],
        ],
        'astreintes' => [
            'title' => 'Modele de table import - astreintes',
            'description' => 'Utilisez les codes emploi et zone deja parametres. Actif accepte 1 ou 0.',
            'columns' => ['emploi_code', 'zone_code', 'montant_astreinte', 'actif'],
            'example' => ['EMP001', 'Z01', '15000', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'emplois' => [
            'title' => 'Modele de table import - emplois',
            'description' => 'Les champs enseignant et actif acceptent 1 ou 0.',
            'columns' => ['code', 'libelle', 'enseignant', 'actif'],
            'example' => ['EMP001', 'Professeur des colleges', '1', '1'],
            'formats' => ['xlsx', 'xls'],
        ],
        'fonctions' => [
            'title' => 'Modele de table import - fonctions',
            'description' => 'Le montant de l indemnite est numerique et actif accepte 1 ou 0.',
            'columns' => ['code', 'libelle', 'indemnite', 'actif'],
            'example' => ['F001', 'Chef de service', '25000', '1'],
            'formats' => ['xlsx', 'xls'],
        ],
        'localites' => [
            'title' => 'Modele de table import - localites',
            'description' => 'La zone doit etre renseignee avec un code deja present. Region et provinces sont optionnelles.',
            'columns' => ['region', 'province', 'localite', 'zone', 'code', 'actif'],
            'example' => ['Lagunes', 'Abidjan', 'Abidjan', 'ZN01', 'LOC01', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'logements' => [
            'title' => 'Modele de table import - logements',
            'description' => 'Les colonnes enseignant et en_classe acceptent oui/non ou 1/0. Pour un non enseignant, en_classe est non applicable et sera ignore.',
            'columns' => ['categorie_code', 'enseignant', 'en_classe', 'montant_logement', 'actif'],
            'example' => ['CAT1', 'Oui', 'Non', '30000', 'Oui'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'niveau1' => [
            'title' => 'Modele de table import - niveau 1',
            'description' => 'Actif accepte 1 ou 0.',
            'columns' => ['code', 'libelle', 'actif'],
            'example' => ['N1', 'Niveau 1', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'niveau2' => [
            'title' => 'Modele de table import - niveau 2',
            'description' => 'Le niveau 1 doit etre renseigne avec son code existant.',
            'columns' => ['niveau1_code', 'code', 'libelle', 'actif'],
            'example' => ['N1', 'N2A', 'Niveau 2 A', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'niveau3' => [
            'title' => 'Modele de table import - niveau 3',
            'description' => 'Le niveau 2 doit etre renseigne avec son code existant. Si le code du niveau 3 ne commence pas par BF, la localite sera automatiquement Ouagadougou.',
            'columns' => ['niveau2_code', 'code', 'libelle', 'localite_code', 'actif'],
            'example' => ['N2A', 'BF123', 'Niveau 3 A', 'LOC01', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'niveau4' => [
            'title' => 'Modele de table import - niveau 4',
            'description' => 'Les codes niveau 3 et action doivent deja exister. La localite est optionnelle et, si le code du niveau 3 ne commence pas par BF, elle sera automatiquement Ouagadougou.',
            'columns' => ['niveau3_code', 'action_code', 'localite_code', 'code', 'libelle', 'actif'],
            'example' => ['BF123', 'AC001', 'LOC01', 'N4A', 'Niveau 4 A', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'positions-administratives' => [
            'title' => 'Modele de table import - positions administratives',
            'description' => 'Nature attend par exemple en_activite, sortie_temporaire ou sortie_definitive.',
            'columns' => ['code', 'libelle', 'nature', 'actif'],
            'example' => ['PA01', 'Disponibilite', 'sortie_temporaire', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'programmes' => [
            'title' => 'Modele de table import - programmes',
            'description' => 'Respectez les noms de colonnes code et libelle.',
            'columns' => ['code', 'libelle'],
            'example' => ['P001', 'Programme education'],
            'formats' => ['xlsx', 'csv'],
        ],
        'specialites' => [
            'title' => 'Modele de table import - specialites',
            'description' => 'Respectez les noms de colonnes code et libelle.',
            'columns' => ['code', 'libelle'],
            'example' => ['SP01', 'Mathematiques'],
            'formats' => ['xlsx', 'xls'],
        ],
        'specifiques_harmonises' => [
            'title' => 'Modele de table import - specifiques harmonises',
            'description' => 'Utilisez les codes emploi et zone deja parametres. Actif accepte 1 ou 0.',
            'columns' => ['emploi_code', 'zone_code', 'montant_specifique_harmonise', 'actif'],
            'example' => ['EMP001', 'Z01', '20000', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'technicites' => [
            'title' => 'Modele de table import - technicites',
            'description' => 'L echelle doit etre renseignee avec un code existant. Actif accepte 1 ou 0.',
            'columns' => ['echelle_code', 'montant_technicite', 'actif'],
            'example' => ['E01', '10000', '1'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ],
        'type-enseignants' => [
            'title' => 'Modele de table import - type enseignants',
            'description' => 'Respectez les noms de colonnes code et libelle.',
            'columns' => ['code', 'libelle'],
            'example' => ['TE01', 'Enseignant du secondaire'],
            'formats' => ['xlsx', 'xls'],
        ],
    ];

    $preset = $presets[$resource] ?? [
        'title' => 'Modele de table import',
        'description' => 'Respectez exactement les noms de colonnes du fichier Excel.',
        'columns' => [],
        'example' => [],
        'formats' => ['xlsx', 'xls', 'csv'],
    ];
@endphp

@include('partials.import-template', $preset)
