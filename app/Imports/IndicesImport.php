<?php

namespace App\Imports;

use App\Models\Indice;
use App\Models\Echelon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class IndicesImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {

        foreach ($rows as $row) {

            $code = $row['echelon_code'] ?? null;
            $indice = $row['indice'] ?? null;

            if (!$code || !$indice) {
                continue;
            }

            $echelon = Echelon::where('code', $code)->first();

            if (!$echelon) {
                continue;
            }

            $solde = ceil($indice * 2331 / 12);
            $ir = $solde * 0.10;
            $carfo = $solde * 0.135;

            Indice::updateOrCreate(

                [
                    'echelon_id' => $echelon->id
                ],

                [
                    'indice' => $indice,
                    'solde_indiciaire' => $solde,
                    'ir' => $ir,
                    'carfo' => $carfo
                ]

            );
        }
    }
}
