<?php

namespace App\Imports;

use App\Models\Fonction;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FonctionsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return Fonction::updateOrCreate(
            ['code' => $row['code']],
            [
                'libelle' => $row['libelle'],
                'indemnite' => $row['indemnite'] ?? 0,
                'actif' => $row['actif'] ?? 1,
            ]
        );
    }
}
