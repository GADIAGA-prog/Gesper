<?php

namespace App\Exports;

use App\Models\Agent;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AgentsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Agent::with([
            'emploi',
            'indice.echelon',
            'fonction',
            'position',
            'niveau3',
            'niveau4',
            'localiteItem',
            'typeEnseignement',
            'specialite',
        ])->get()->map(function ($a) {
            return [
                'matricule' => $a->matricule,
                'cle' => $a->cle,
                'nom' => $a->nom,
                'prenoms' => $a->prenoms,
                'sexe' => $a->sexe,
                'date_naissance' => $a->date_naissance,
                'date_integration' => $a->date_integration,
                'date_effet_emploi' => $a->date_effet_emploi,
                'emploi' => $a->emploi->code ?? '',
                'echelon' => $a->indice->echelon->code ?? '',
                'indice' => $a->indice->indice ?? '',
                'fonction' => $a->fonction->code ?? '',
                'position' => $a->position->code ?? '',
                'niveau3' => $a->resolved_niveau3?->code ?? '',
                'niveau4' => $a->resolved_niveau_code ?? '',
                'type_enseignement' => $a->typeEnseignement->code ?? '',
                'specialite' => $a->specialite->code ?? '',
                'statut' => $a->statut,
                'nb_enfants' => $a->nb_enfants,
                'en_classe' => $a->en_classe,
                'allocation_familiale' => $a->allocation_familiale,
                'exploitation_reseau' => $a->exploitation_reseau,
                'volume_horaire_du' => $a->volume_horaire_du,
                'volume_horaire_assure' => $a->volume_horaire_assure,
                'distinction_honorifique' => $a->distinction_honorifique,
                'contact' => $a->contact,
                'localite' => $a->resolved_localite_code ?? $a->localite,
                'date_retraite' => $a->date_retraite,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'matricule',
            'cle',
            'nom',
            'prenoms',
            'sexe',
            'date_naissance',
            'date_integration',
            'date_effet_emploi',
            'emploi',
            'echelon',
            'indice',
            'fonction',
            'position',
            'niveau3',
            'niveau4',
            'type_enseignement',
            'specialite',
            'statut',
            'nb_enfants',
            'en_classe',
            'allocation_familiale',
            'exploitation_reseau',
            'volume_horaire_du',
            'volume_horaire_assure',
            'distinction_honorifique',
            'contact',
            'localite',
            'date_retraite',
        ];
    }
}
