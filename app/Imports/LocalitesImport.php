<?php

namespace App\Imports;

use App\Models\Localite;
use App\Models\Zone;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LocalitesImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $region = trim((string) ($row['region'] ?? ''));
            $province = trim((string) ($row['province'] ?? $row['provinces'] ?? ''));
            $localite = trim((string) ($row['localite'] ?? $row['libelle'] ?? $row['libellé'] ?? ''));
            $zoneCode = trim((string) ($row['zone'] ?? $row['zone_code'] ?? ''));
            $code = trim((string) ($row['code'] ?? ''));
            $actifValue = trim((string) ($row['actif'] ?? '1'));

            if ($zoneCode === '' || $code === '' || $localite === '') {
                $this->skipped++;
                continue;
            }

            $zone = Zone::where('code', $zoneCode)->first();

            if (! $zone) {
                $this->skipped++;
                continue;
            }

            $actif = in_array(
                mb_strtolower($actifValue),
                ['1', 'oui', 'true', 'actif', 'yes'],
                true
            );

            Localite::updateOrCreate(
                [
                    'zone_id' => $zone->id,
                    'code' => $code,
                ],
                [
                    'region' => $region !== '' ? $region : null,
                    'provinces' => $province !== '' ? $province : null,
                    'libelle' => $localite,
                    'actif' => $actif,
                ]
            );

            $this->imported++;
        }
    }
}
