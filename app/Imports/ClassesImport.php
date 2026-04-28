<?php

namespace App\Imports;

use App\Models\Classe;
use App\Models\Echelle;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ClassesImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        $echelleCode = trim($row['echelle'] ?? '');
        $code = trim($row['code'] ?? '');
        $libelle = trim($row['libelle'] ?? '');

        if (!$echelleCode || !$code || !$libelle) {
            return null;
        }

        $echelle = Echelle::where('code', $echelleCode)->first();
        if (!$echelle) {
            return null;
        }

        return Classe::updateOrCreate(
            ['code' => $code],
            [
                'libelle' => $libelle,
                'echelle_id' => $echelle->id
            ]
        );
    }
}