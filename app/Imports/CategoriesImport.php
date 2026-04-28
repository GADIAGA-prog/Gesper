<?php

namespace App\Imports;

use App\Models\Categorie;
use Maatwebsite\Excel\Concerns\ToModel;

class CategoriesImport implements ToModel
{
    public function model(array $row)
    {
        $code = trim((string) ($row[0] ?? ''));
        $libelle = trim((string) ($row[1] ?? ''));

        if ($code === '' || strcasecmp($code, 'code') === 0 || $libelle === '') {
            return null;
        }

        return Categorie::updateOrCreate(
            ['code' => $code],
            ['libelle' => $libelle]
        );
    }
}
