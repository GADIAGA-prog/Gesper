<?php

namespace App\Imports;

use App\Models\Emploi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EmploisImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Supporte plusieurs variantes d'entêtes (Excel pas toujours propre)
        $code = $row['code'] ?? $row['Code'] ?? $row['CODE'] ?? null;
        $libelle = $row['libelle'] ?? $row['Libelle'] ?? $row['LIBELLE'] ?? null;

        if (!$code || !$libelle) return null;

        $enseignant = $row['enseignant'] ?? $row['Enseignant'] ?? 0;
        $actif      = $row['actif'] ?? $row['Actif'] ?? 1;

        // Normalisation bool
        $enseignant = in_array(strtolower((string)$enseignant), ['1', 'oui', 'true', 'vrai'], true) ? 1 : 0;
        $actif      = in_array(strtolower((string)$actif), ['0', 'non', 'false', 'faux'], true) ? 0 : 1;

        // Update or create par code
        return Emploi::updateOrCreate(
            ['code' => trim((string)$code)],
            [
                'libelle' => trim((string)$libelle),
                'enseignant' => $enseignant,
                'actif' => $actif,
            ]
        );
    }
}