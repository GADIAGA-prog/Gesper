<?php

namespace App\Imports;

use App\Models\Agent;
use App\Models\Echelon;
use App\Models\Emploi;
use App\Models\Fonction;
use App\Models\Indice;
use App\Models\Localite;
use App\Models\Niveau3;
use App\Models\Niveau4;
use App\Models\PositionAdministrative;
use App\Models\Specialite;
use App\Models\TypeEnseignement;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AgentsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $matricule = trim((string) ($row['matricule'] ?? ''));

        if ($matricule === '') {
            return null;
        }

        $echelon = Echelon::where('code', $row['echelon'] ?? null)->first();

        $indice = null;
        if ($echelon) {
            $indice = Indice::where('echelon_id', $echelon->id)
                ->where('indice', $row['indice'] ?? null)
                ->with('echelon.classe.echelle')
                ->first();
        }

        $fonction = Fonction::where('code', $row['fonction'] ?? null)->first();
        $position = PositionAdministrative::where('code', $row['position'] ?? null)->first();
        $emploi = Emploi::where('code', $row['emploi'] ?? null)->first();
        $niveau4 = Niveau4::with(['niveau3.localite', 'localite'])->where('code', $row['niveau4'] ?? null)->first();
        $niveau3 = $niveau4?->niveau3;

        if (! $niveau3) {
            $niveau3 = Niveau3::with('localite')->where('code', $row['niveau3'] ?? null)->first();
        }

        $localite = Agent::resolveLocaliteValue(
            $niveau3,
            $niveau4,
            Localite::where('code', $row['localite'] ?? null)->first()
        );
        $typeEnseignement = TypeEnseignement::where('code', $row['type_enseignement'] ?? null)->first();
        $specialite = Specialite::where('code', $row['specialite'] ?? null)->first();

        $nbEnfants = (int) ($row['nb_enfants'] ?? 0);
        $isEnseignant = (bool) ($emploi?->enseignant);
        $enClasse = $isEnseignant && $this->isTruthy($row['en_classe'] ?? 0);

        $payload = [
            'cle' => $this->normalizeAlphabetic($row['cle'] ?? null),
            'nom' => trim((string) ($row['nom'] ?? '')),
            'prenoms' => trim((string) ($row['prenoms'] ?? '')),
            'sexe' => strtoupper(trim((string) ($row['sexe'] ?? 'M'))) ?: 'M',
            'date_naissance' => $row['date_naissance'] ?? null,
            'date_integration' => $row['date_integration'] ?? null,
            'date_effet_emploi' => $row['date_effet_emploi'] ?? null,
            'emploi_id' => $emploi?->id,
            'indice_id' => $indice?->id,
            'fonction_id' => $fonction?->id,
            'position_id' => $position?->id,
            'niveau3_id' => $niveau3?->id,
            'niveau4_id' => $niveau4?->id,
            'localite_id' => $localite?->id,
            'type_enseignement_id' => $typeEnseignement?->id,
            'specialite_id' => $specialite?->id,
            'statut' => $enClasse ? 'En classe' : 'Au bureau',
            'nb_enfants' => $nbEnfants,
            'en_classe' => $enClasse,
            'allocation_familiale' => $nbEnfants * Agent::ALLOCATION_FAMILIALE_PAR_ENFANT,
            'exploitation_reseau' => $this->normalizeFloat($row['exploitation_reseau'] ?? null),
            'volume_horaire_du' => $isEnseignant ? $this->normalizeFloat($row['volume_horaire_du'] ?? null) : null,
            'volume_horaire_assure' => $isEnseignant ? $this->normalizeFloat($row['volume_horaire_assure'] ?? null) : null,
            'distinction_honorifique' => $this->nullableString($row['distinction_honorifique'] ?? null),
            'contact' => $this->nullableString($row['contact'] ?? null),
            'localite' => $localite?->libelle ?? $this->nullableString($row['localite'] ?? null),
            'structure_id' => null,
        ];

        $payload['date_retraite'] = Agent::resolveDateRetraiteValue($payload['date_naissance'], $indice);

        $agent = Agent::withTrashed()->firstOrNew(['matricule' => $matricule]);
        $agent->fill($payload);

        if ($agent->exists && method_exists($agent, 'trashed') && $agent->trashed()) {
            $agent->forceFill(['deleted_at' => null]);
        }

        return $agent;
    }

    private function isTruthy(mixed $value): bool
    {
        return in_array(
            mb_strtolower(trim((string) $value)),
            ['1', 'oui', 'true', 'yes', 'vrai'],
            true
        );
    }

    private function normalizeFloat(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    private function nullableString(mixed $value): ?string
    {
        $normalized = trim((string) $value);

        return $normalized === '' ? null : $normalized;
    }

    private function normalizeAlphabetic(mixed $value): ?string
    {
        $normalized = strtoupper(trim((string) $value));

        if ($normalized === '' || preg_match('/^[A-Z]+$/', $normalized) !== 1) {
            return null;
        }

        return $normalized;
    }
}
