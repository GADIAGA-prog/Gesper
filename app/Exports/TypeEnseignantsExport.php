<?php

namespace App\Exports;

use App\Models\TypeEnseignant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TypeEnseignantsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return TypeEnseignant::orderByRaw('CAST(code AS UNSIGNED), code')->get();
    }

    public function headings(): array
    {
        return [
            'code',
            'libelle',
        ];
    }

    public function map($row): array
    {
        return [
            $row->code,
            $row->libelle,
        ];
    }
}
