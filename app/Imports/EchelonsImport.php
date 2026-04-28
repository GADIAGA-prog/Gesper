<?php

namespace App\Imports;

use App\Models\Echelon;
use App\Models\Classe;

use Illuminate\Support\Collection;

use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EchelonsImport implements ToCollection, WithHeadingRow
{

    public function collection(Collection $rows)
    {

        foreach ($rows as $row) {

            $classe = Classe::where('code', $row['classe_code'])->first();

            if (!$classe) {
                continue;
            }

            Echelon::updateOrCreate(
                [
                    'classe_id' => $classe->id,
                    'code' => $row['code']
                ],
                [
                    'libelle' => $row['libelle']
                ]
            );
        }
    }
}
