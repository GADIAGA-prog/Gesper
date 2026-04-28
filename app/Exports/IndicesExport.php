<?php

namespace App\Exports;

use App\Models\Indice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IndicesExport implements FromCollection, WithHeadings
{

    public function collection()
    {

        return Indice::with('echelon')
            ->get()
            ->map(function ($i) {

                return [

                    'echelon_code' => $i->echelon->code,
                    'indice' => $i->indice

                ];
            });
    }

    public function headings(): array
    {

        return [

            'echelon_code',
            'indice'

        ];
    }
}
