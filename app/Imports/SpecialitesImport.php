<?php

namespace App\Imports;

use App\Models\Specialite;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SpecialitesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $code = trim((string) ($row['code'] ?? ''));
        $libelle = trim((string) ($row['libelle'] ?? ''));

        if ($code === '' || $libelle === '') {
            return null;
        }

        return Specialite::updateOrCreate(
            ['code' => $code],
            ['libelle' => $libelle]
        );
    }
}
