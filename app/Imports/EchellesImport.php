<?php

namespace App\Imports;

use App\Models\Echelle;
use App\Models\Categorie;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EchellesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $categorieCode = trim((string)($row['categorie'] ?? ''));
        $code = trim((string)($row['code'] ?? ''));
        $libelle = trim((string)($row['libelle'] ?? ''));
        $ageDepartRetraite = $row['age_depart_retraite'] ?? null;

        if ($categorieCode === '' || $code === '' || $libelle === '') {
            return null;
        }

        if ($ageDepartRetraite !== null && $ageDepartRetraite !== '' && ! is_numeric($ageDepartRetraite)) {
            return null;
        }

        $categorie = Categorie::where('code', $categorieCode)->first();
        if (!$categorie) return null;

        return Echelle::updateOrCreate(
            ['code' => $code],
            [
                'categorie_id' => $categorie->id,
                'libelle' => $libelle,
                'age_depart_retraite' => $ageDepartRetraite === '' || $ageDepartRetraite === null
                    ? null
                    : (int) $ageDepartRetraite,
            ]
        );
    }
}
