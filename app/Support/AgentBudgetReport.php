<?php

namespace App\Support;

use App\Models\Agent;
use App\Models\Astreinte;
use App\Models\Logement;
use App\Models\SpecifiqueHarmonise;
use App\Models\Technicite;
use Illuminate\Support\Collection;

class AgentBudgetReport
{
    public static function rows(Collection $agents): Collection
    {
        $logements = Logement::query()
            ->where('actif', true)
            ->get()
            ->keyBy(fn (Logement $item) => self::logementKey(
                (string) $item->categorie_id,
                (bool) $item->enseignant,
                (string) $item->type_enseignant
            ));

        $astreintes = Astreinte::query()
            ->where('actif', true)
            ->get()
            ->keyBy(fn (Astreinte $item) => self::pairKey((string) $item->emploi_code, (string) $item->zone_code));

        $specifiques = SpecifiqueHarmonise::query()
            ->where('actif', true)
            ->get()
            ->keyBy(fn (SpecifiqueHarmonise $item) => self::pairKey((string) $item->emploi_code, (string) $item->zone_code));

        $technicites = Technicite::query()
            ->where('actif', true)
            ->get()
            ->keyBy(fn (Technicite $item) => (string) $item->echelle_code);

        return $agents->map(function (Agent $agent) use ($logements, $astreintes, $specifiques, $technicites) {
            $categorie = optional(optional(optional(optional($agent->indice)->echelon)->classe)->echelle)->categorie;
            $echelle = optional(optional(optional($agent->indice)->echelon)->classe)->echelle;
            $classe = optional(optional($agent->indice)->echelon)->classe;
            $echelon = optional($agent->indice)->echelon;
            $programme = optional(optional(optional($agent->niveau4)->action)->programme)->libelle
                ?? optional(optional($agent->structure)->programme)->libelle;
            $action = optional(optional($agent->niveau4)->action)->libelle
                ?? optional(optional($agent->structure)->action)->libelle;
            $zone = optional(optional($agent->localiteItem)->zone)->code;
            $emploiCode = optional($agent->emploi)->code;

            $technicity = $technicites->get((string) optional($echelle)->code);
            $astreinte = $astreintes->get(self::pairKey((string) $emploiCode, (string) $zone));
            $specifique = $specifiques->get(self::pairKey((string) $emploiCode, (string) $zone));
            $logement = $logements->get(self::logementKey(
                (string) optional($categorie)->id,
                (bool) optional($agent->emploi)->enseignant,
                $agent->en_classe ? 'classe' : 'bureau'
            ));

            $soldeIndiciaire = (float) (optional($agent->indice)->solde_indiciaire ?? 0);
            $ir = (float) (optional($agent->indice)->ir ?? 0);
            $indemniteResponsabilite = (float) (optional($agent->fonction)->indemnite ?? 0);
            $montantAstreinte = (float) ($astreinte?->montant_astreinte ?? 0);
            $montantLogement = (float) ($logement?->montant_logement ?? 0);
            $montantTechnicite = (float) ($technicity?->montant_technicite ?? 0);
            $montantSpecifique = (float) ($specifique?->montant_specifique_harmonise ?? 0);
            $exploitation = (float) ($agent->exploitation_reseau ?? 0);
            $allocationFamiliale = (float) ($agent->allocation_familiale ?? 0);
            $carfo = (float) (optional($agent->indice)->carfo ?? 0);
            $autres = $montantSpecifique + $exploitation;
            $totalMensuel = $soldeIndiciaire + $ir + $indemniteResponsabilite + $montantAstreinte + $montantLogement
                + $montantTechnicite + $autres + $allocationFamiliale + $carfo;

            return collect([
                'agent' => $agent,
                'matricule' => $agent->matricule,
                'nom_complet' => trim($agent->nom . ' ' . $agent->prenoms),
                'niveau4' => $agent->resolved_niveau_libelle,
                'programme' => $programme,
                'action' => $action,
                'categorie' => optional($categorie)->code,
                'echelle' => optional($echelle)->code,
                'classe' => optional($classe)->code,
                'echelon' => optional($echelon)->code,
                'indice' => optional($agent->indice)->indice,
                'solde_indiciaire' => $soldeIndiciaire,
                'ir' => $ir,
                'indemnite_responsabilite' => $indemniteResponsabilite,
                'astreinte' => $montantAstreinte,
                'logement' => $montantLogement,
                'technicite' => $montantTechnicite,
                'autres' => $autres,
                'allocation_familiale' => $allocationFamiliale,
                'carfo' => $carfo,
                'total_mensuel' => $totalMensuel,
                'incidence_annuelle' => $totalMensuel * 12,
            ]);
        });
    }

    public static function totals(Collection $rows): array
    {
        return [
            'effectif' => $rows->count(),
            'solde_indiciaire' => $rows->sum('solde_indiciaire'),
            'ir' => $rows->sum('ir'),
            'indemnite_responsabilite' => $rows->sum('indemnite_responsabilite'),
            'astreinte' => $rows->sum('astreinte'),
            'logement' => $rows->sum('logement'),
            'technicite' => $rows->sum('technicite'),
            'autres' => $rows->sum('autres'),
            'allocation_familiale' => $rows->sum('allocation_familiale'),
            'carfo' => $rows->sum('carfo'),
            'total_mensuel' => $rows->sum('total_mensuel'),
            'incidence_annuelle' => $rows->sum('incidence_annuelle'),
        ];
    }

    private static function pairKey(string $left, string $right): string
    {
        return $left . '|' . $right;
    }

    private static function logementKey(string $categorieId, bool $enseignant, string $typeEnseignant): string
    {
        return $categorieId . '|' . (int) $enseignant . '|' . $typeEnseignant;
    }
}

