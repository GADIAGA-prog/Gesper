<?php

namespace App\Imports;

use App\Models\Programme;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProgrammesImport implements ToCollection, WithHeadingRow
{

    public function collection(Collection $rows)
    {

        foreach ($rows as $row) {

            $code = $row['code'] ?? null;
            $libelle = $row['libelle'] ?? null;

            if (!$code || !$libelle) {
                continue;
            }

            Programme::updateOrCreate(

                ['code' => $code],

                [
                    'libelle' => $libelle
                ]

            );
        }
    }
}
