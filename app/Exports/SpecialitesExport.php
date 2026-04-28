<?php

namespace App\Exports;

use App\Models\Specialite;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SpecialitesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Specialite::select('code', 'libelle')->get();
    }

    public function headings(): array
    {
        return [
            'code',
            'libelle'
        ];
    }
}
