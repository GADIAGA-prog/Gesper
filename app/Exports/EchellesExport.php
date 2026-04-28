<?php

namespace App\Exports;

use App\Models\Echelle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EchellesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Echelle::with('categorie')
            ->orderByRaw("CAST(code AS UNSIGNED) asc")
            ->orderBy('code', 'asc')
            ->get()
            ->map(function ($e) {
                return [
                    'categorie' => optional($e->categorie)->code,
                    'code' => $e->code,
                    'libelle' => $e->libelle,
                    'age_depart_retraite' => $e->age_depart_retraite,
                ];
            });
    }

    public function headings(): array
    {
        return ['categorie', 'code', 'libelle', 'age_depart_retraite'];
    }
}
