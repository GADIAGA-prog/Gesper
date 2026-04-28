<?php

namespace App\Exports;

use App\Models\Action;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ActionsExport implements FromCollection, WithHeadings
{

    public function collection()
    {

        return Action::with('programme')
            ->get()
            ->map(function ($i) {

                return [

                    'programme_code' => $i->programme->code ?? '',
                    'code' => $i->code,
                    'libelle' => $i->libelle

                ];
            });
    }


    public function headings(): array
    {

        return [

            'programme_code',
            'code',
            'libelle'

        ];
    }
}
