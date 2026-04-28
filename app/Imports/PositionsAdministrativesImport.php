<?php

namespace App\Imports;

use App\Models\PositionAdministrative;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PositionsAdministrativesImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $code = trim((string) ($row['code'] ?? ''));
            $libelle = trim((string) ($row['libelle'] ?? $row['libellÃ©'] ?? ''));
            $nature = trim((string) ($row['nature'] ?? ''));
            $actifRaw = trim((string) ($row['actif'] ?? '1'));

            if ($code === '' || $libelle === '' || $nature === '') {
                $this->skipped++;
                continue;
            }

            if (! in_array($nature, ['en_activite', 'sortie_temporaire', 'sortie_definitive'], true)) {
                $this->skipped++;
                continue;
            }

            $actif = in_array(mb_strtolower($actifRaw), ['1', 'oui', 'true', 'actif', 'yes'], true);

            PositionAdministrative::updateOrCreate(
                ['code' => $code],
                [
                    'libelle' => $libelle,
                    'nature' => $nature,
                    'actif' => $actif,
                ]
            );

            $this->imported++;
        }
    }
}
