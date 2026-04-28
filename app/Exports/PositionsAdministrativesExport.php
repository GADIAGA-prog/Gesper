<?php

namespace App\Exports;

use App\Models\PositionAdministrative;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PositionsAdministrativesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected $search = null,
        protected $nature = null
    ) {}

    public function collection()
    {
        return PositionAdministrative::query()
            ->when($this->nature, fn($q) => $q->where('nature', $this->nature))
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhere('nature', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item, $key) {
                return [
                    'N°' => $key + 1,
                    'Code' => $item->code,
                    'Libellé' => $item->libelle,
                    'Nature' => $item->nature_label,
                    'Actif' => $item->actif ? 'Oui' : 'Non',
                ];
            });
    }

    public function headings(): array
    {
        return ['N°', 'Code', 'Libellé', 'Nature', 'Actif'];
    }
}
