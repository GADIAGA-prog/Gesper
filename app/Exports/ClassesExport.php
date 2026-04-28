<?php

namespace App\Exports;

use App\Models\Classe;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClassesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Classe::query()
            ->with('echelle:id,code')
            ->orderBy('code')
            ->get()
            ->map(function ($c) {
                return [
                    'echelle' => optional($c->echelle)->code, // clé de liaison
                    'code'    => $c->code,
                    'libelle' => $c->libelle,
                ];
            });
    }

    public function headings(): array
    {
        return ['echelle', 'code', 'libelle'];
    }
}
