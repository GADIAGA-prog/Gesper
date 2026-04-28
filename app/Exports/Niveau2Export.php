<?php

namespace App\Exports;

use App\Models\Niveau2;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Niveau2Export implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected $niveau1Id = null,
        protected $search = null
    ) {}

    public function collection()
    {
        return Niveau2::with('niveau1')
            ->when($this->niveau1Id, fn($q) => $q->where('niveau1_id', $this->niveau1Id))
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhereHas('niveau1', fn($n1) => $n1->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item, $key) {
                return [
                    'N°' => $key + 1,
                    'Niveau 1' => $item->niveau1?->libelle,
                    'Code' => $item->code,
                    'Libellé' => $item->libelle,
                    'Actif' => $item->actif ? 'Oui' : 'Non',
                ];
            });
    }

    public function headings(): array
    {
        return ['N°', 'Niveau 1', 'Code', 'Libellé', 'Actif'];
    }
}