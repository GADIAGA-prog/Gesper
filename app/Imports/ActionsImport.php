<?php

namespace App\Imports;

use App\Models\Action;
use App\Models\Programme;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ActionsImport implements ToCollection, WithHeadingRow
{

    public function collection(Collection $rows)
    {

        foreach ($rows as $row) {

            $programme_code = $row['programme_code'] ?? null;
            $code = $row['code'] ?? null;
            $libelle = $row['libelle'] ?? null;

            if (!$programme_code || !$code || !$libelle) {
                continue;
            }

            $programme = Programme::where('code', $programme_code)->first();

            if (!$programme) {
                continue;
            }

            Action::updateOrCreate(

                ['code' => $code],

                [
                    'programme_id' => $programme->id,
                    'libelle' => $libelle
                ]

            );
        }
    }
}
