<?php

namespace App\Exports;

use App\Models\Fonction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FonctionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Fonction::select(
            'code',
            'libelle',
            'indemnite',
            'actif'
        )->orderByRaw('CAST(code AS UNSIGNED), code')->get();
    }

    public function headings(): array
    {
        return [
            'code',
            'libelle',
            'indemnite',
            'actif'
        ];
    }
}
