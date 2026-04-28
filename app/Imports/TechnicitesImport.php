<?php

namespace App\Imports;

use App\Models\Echelle;
use App\Models\Technicite;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TechnicitesImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $echelleCode = trim((string) ($row['echelle_code'] ?? $row['code_echelle'] ?? $row['echelle'] ?? ''));
            $montant = trim((string) ($row['montant_technicite'] ?? $row['montant'] ?? ''));
            $actifRaw = trim((string) ($row['actif'] ?? '1'));

            if ($echelleCode === '' || $montant === '') {
                $this->skipped++;
                continue;
            }

            $echelle = Echelle::where('code', $echelleCode)->first();

            if (! $echelle) {
                $this->skipped++;
                continue;
            }

            $actif = in_array(mb_strtolower($actifRaw), ['1', 'oui', 'true', 'actif', 'yes'], true);

            Technicite::updateOrCreate(
                [
                    'echelle_code' => $echelleCode,
                ],
                [
                    'montant_technicite' => (float) $montant,
                    'actif' => $actif,
                ]
            );

            $this->imported++;
        }
    }
}
