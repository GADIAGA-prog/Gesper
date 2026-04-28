<?php

namespace App\Exports;

use App\Models\Emploi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EmploisExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Emploi::orderByRaw('CAST(code AS UNSIGNED), code')->get();
    }

    public function headings(): array
    {
        return ['code', 'libelle', 'enseignant', 'actif'];
    }

    public function map($row): array
    {
        return [
            $row->code,
            $row->libelle,
            $row->enseignant ? 1 : 0,
            $row->actif ? 1 : 0,
        ];
    }
}