<?php

namespace App\Imports;

use App\Models\Action;
use App\Models\Localite;
use App\Models\Niveau3;
use App\Models\Niveau4;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Niveau4Import implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $niveau3Code = trim((string) ($row['niveau3_code'] ?? $row['niveau_3_code'] ?? $row['niveau3'] ?? ''));
            $actionCode = trim((string) ($row['action_code'] ?? $row['action'] ?? ''));
            $localiteCode = trim((string) ($row['localite_code'] ?? $row['localité_code'] ?? $row['localite'] ?? ''));
            $code = trim((string) ($row['code'] ?? ''));
            $libelle = trim((string) ($row['libelle'] ?? $row['libellé'] ?? ''));
            $actifValue = trim((string) ($row['actif'] ?? '1'));

            if ($niveau3Code === '' || $actionCode === '' || $code === '' || $libelle === '') {
                $this->skipped++;
                continue;
            }

            $niveau3 = Niveau3::where('code', $niveau3Code)->first();
            $action = Action::where('code', $actionCode)->first();
            $localite = $localiteCode === '' ? null : Localite::where('code', $localiteCode)->first();

            if (! $niveau3 || ! $action || ($localiteCode !== '' && ! $localite)) {
                $this->skipped++;
                continue;
            }

            $actif = in_array(
                mb_strtolower($actifValue),
                ['1', 'oui', 'true', 'actif', 'yes'],
                true
            );

            Niveau4::updateOrCreate(
                [
                    'niveau3_id' => $niveau3->id,
                    'action_id' => $action->id,
                    'code' => $code,
                ],
                [
                    'localite_id' => Niveau3::resolveLocaliteId($niveau3->code, $localite?->id),
                    'libelle' => $libelle,
                    'actif' => $actif,
                ]
            );

            $this->imported++;
        }
    }
}
