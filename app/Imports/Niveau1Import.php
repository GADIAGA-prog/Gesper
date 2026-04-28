<?php

namespace App\Imports;

use App\Models\Niveau1;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Niveau1Import implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $code = trim((string) ($row['code'] ?? ''));
            $libelle = trim((string) ($row['libelle'] ?? $row['libellé'] ?? ''));
            $actifValue = trim((string) ($row['actif'] ?? '1'));

            if ($code === '' || $libelle === '') {
                $this->skipped++;
                continue;
            }

            $actif = in_array(
                mb_strtolower($actifValue),
                ['1', 'oui', 'true', 'actif', 'yes'],
                true
            );

            Niveau1::updateOrCreate(
                ['code' => $code],
                [
                    'libelle' => $libelle,
                    'actif' => $actif,
                ]
            );

            $this->imported++;
        }
    }
}