<?php

namespace App\Imports;

use App\Models\Localite;
use App\Models\Niveau2;
use App\Models\Niveau3;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Niveau3Import implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $niveau2Code = trim((string) ($row['niveau2_code'] ?? $row['niveau_2_code'] ?? $row['niveau2'] ?? ''));
            $localiteCode = trim((string) ($row['localite_code'] ?? $row['localite'] ?? ''));
            $code = trim((string) ($row['code'] ?? ''));
            $libelle = trim((string) ($row['libelle'] ?? $row['libellé'] ?? ''));
            $actifValue = trim((string) ($row['actif'] ?? '1'));

            if ($niveau2Code === '' || $code === '' || $libelle === '') {
                $this->skipped++;
                continue;
            }

            $niveau2 = Niveau2::where('code', $niveau2Code)->first();
            $localite = $localiteCode === '' ? null : Localite::where('code', $localiteCode)->first();

            if (! $niveau2 || ($localiteCode !== '' && ! $localite)) {
                $this->skipped++;
                continue;
            }

            $actif = in_array(
                mb_strtolower($actifValue),
                ['1', 'oui', 'true', 'actif', 'yes'],
                true
            );

            Niveau3::updateOrCreate(
                [
                    'niveau2_id' => $niveau2->id,
                    'code' => $code,
                ],
                [
                    'localite_id' => Niveau3::resolveLocaliteId($code, $localite?->id),
                    'libelle' => $libelle,
                    'actif' => $actif,
                ]
            );

            $this->imported++;
        }
    }
}
