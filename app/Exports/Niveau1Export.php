<?php

namespace App\Exports;

use App\Models\Niveau1;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Niveau1Export implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(protected $search = null) {}

    public function collection()
    {
        return Niveau1::query()
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item, $key) {
                return [
                    'N°' => $key + 1,
                    'Code' => $item->code,
                    'Libellé' => $item->libelle,
                    'Actif' => $item->actif ? 'Oui' : 'Non',
                ];
            });
    }

    public function headings(): array
    {
        return ['N°', 'Code', 'Libellé', 'Actif'];
    }
}