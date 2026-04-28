<?php

namespace App\Imports;

use App\Models\Niveau1;
use App\Models\Niveau2;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Niveau2Import implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $niveau1Code = trim((string) ($row['niveau1_code'] ?? $row['niveau_1_code'] ?? $row['niveau1'] ?? ''));
            $code = trim((string) ($row['code'] ?? ''));
            $libelle = trim((string) ($row['libelle'] ?? $row['libellé'] ?? ''));
            $actifValue = trim((string) ($row['actif'] ?? '1'));

            if ($niveau1Code === '' || $code === '' || $libelle === '') {
                $this->skipped++;
                continue;
            }

            $niveau1 = Niveau1::where('code', $niveau1Code)->first();

            if (! $niveau1) {
                $this->skipped++;
                continue;
            }

            $actif = in_array(
                mb_strtolower($actifValue),
                ['1', 'oui', 'true', 'actif', 'yes'],
                true
            );

            Niveau2::updateOrCreate(
                [
                    'niveau1_id' => $niveau1->id,
                    'code' => $code,
                ],
                [
                    'libelle' => $libelle,
                    'actif' => $actif,
                ]
            );

            $this->imported++;
        }
    }
}