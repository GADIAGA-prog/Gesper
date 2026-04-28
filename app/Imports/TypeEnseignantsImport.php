<?php

namespace App\Imports;

use App\Models\TypeEnseignant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TypeEnseignantsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Colonnes attendues: code, libelle
        $code = trim((string)($row['code'] ?? ''));
        $libelle = trim((string)($row['libelle'] ?? ''));

        if ($code === '' || $libelle === '') {
            return null; // ignore lignes vides/mal formées
        }

        // Upsert par code
        return TypeEnseignant::updateOrCreate(
            ['code' => $code],
            ['libelle' => $libelle]
        );
    }
}
