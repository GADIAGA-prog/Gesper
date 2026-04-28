<?php

namespace App\Imports;

use App\Models\Emploi;
use App\Models\SpecifiqueHarmonise;
use App\Models\Zone;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SpecifiquesHarmonisesImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $emploiCode = trim((string) ($row['emploi_code'] ?? ''));
            $zoneCode = trim((string) ($row['zone_code'] ?? ''));
            $montant = trim((string) ($row['montant_specifique_harmonise'] ?? $row['montant'] ?? ''));
            $actifRaw = trim((string) ($row['actif'] ?? '1'));

            if ($emploiCode === '' || $zoneCode === '' || $montant === '') {
                $this->skipped++;
                continue;
            }

            $emploi = Emploi::where('code', $emploiCode)->first();
            $zone = Zone::where('code', $zoneCode)->first();

            if (! $emploi || ! $zone) {
                $this->skipped++;
                continue;
            }

            $actif = in_array(mb_strtolower($actifRaw), ['1', 'oui', 'true', 'actif', 'yes'], true);

            SpecifiqueHarmonise::updateOrCreate(
                [
                    'emploi_code' => $emploiCode,
                    'zone_code' => $zoneCode,
                ],
                [
                    'montant_specifique_harmonise' => (float) $montant,
                    'actif' => $actif,
                ]
            );

            $this->imported++;
        }
    }
}
