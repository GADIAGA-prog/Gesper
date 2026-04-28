<?php

namespace App\Exports;

use App\Models\Echelon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EchelonsExport implements FromCollection, WithHeadings
{

    public function collection()
    {
        return Echelon::with('classe')
            ->get()
            ->map(function ($e) {

                return [
                    'classe_code' => $e->classe->code ?? '',
                    'code' => $e->code,
                    'libelle' => $e->libelle
                ];
            });
    }

    public function headings(): array
    {
        return [
            'classe_code',
            'code',
            'libelle'
        ];
    }
}
