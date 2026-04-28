<?php

namespace App\Imports;

use App\Models\Categorie;
use App\Models\Logement;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LogementsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public int $imported = 0;
    public int $created = 0;
    public int $updated = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $categorieCode = trim((string) ($row['categorie_code'] ?? $row['categorie'] ?? ''));
            $enseignantRaw = trim((string) ($row['enseignant'] ?? $row['enseignants'] ?? '0'));
            $enClasseRaw = trim((string) ($row['en_classe'] ?? $row['type_enseignant'] ?? '0'));
            $montant = $this->normalizeAmount($row['montant_logement'] ?? $row['montant'] ?? null);
            $actifRaw = trim((string) ($row['actif'] ?? '1'));

            if ($categorieCode === '' || $montant === null) {
                $this->skipped++;
                continue;
            }

            $categorie = Categorie::where('code', $categorieCode)->first();

            if (! $categorie) {
                $this->skipped++;
                continue;
            }

            $enseignant = $this->isTruthy($enseignantRaw);
            $enClasse = $enseignant && $this->isClasse($enClasseRaw);
            $typeEnseignant = $enseignant && $enClasse ? 'classe' : 'bureau';
            $actif = $this->isTruthy($actifRaw, ['actif']);

            $attributes = [
                'categorie_id' => $categorie->id,
                'enseignant' => $enseignant,
                'type_enseignant' => $typeEnseignant,
            ];

            $values = [
                'montant_logement' => $montant,
                'actif' => $actif,
            ];

            $logement = Logement::firstOrNew($attributes);
            $exists = $logement->exists;
            $logement->fill($values);
            $logement->save();

            $this->imported++;

            if ($exists) {
                $this->updated++;
            } else {
                $this->created++;
            }
        }
    }

    private function isTruthy(string $value, array $extraTruthy = []): bool
    {
        $normalized = mb_strtolower(trim($value));

        return in_array($normalized, array_merge(['1', 'oui', 'true', 'yes', 'vrai'], $extraTruthy), true);
    }

    private function isClasse(string $value): bool
    {
        $normalized = mb_strtolower(trim($value));

        return in_array($normalized, ['1', 'oui', 'true', 'yes', 'vrai', 'classe', 'en classe'], true);
    }

    private function normalizeAmount(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }

        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $normalized = trim((string) $value);

        if ($normalized === '') {
            return null;
        }

        $normalized = str_replace("\xc2\xa0", ' ', $normalized);
        $normalized = preg_replace('/\s+/u', '', $normalized) ?? '';
        $normalized = str_replace(',', '.', $normalized);

        return is_numeric($normalized) ? (float) $normalized : null;
    }
}
