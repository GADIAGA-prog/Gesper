<?php

namespace App\Exports;

use App\Models\Niveau3;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Niveau3Export implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected $niveau2Id = null,
        protected $search = null
    ) {
    }

    public function collection()
    {
        return Niveau3::with(['niveau2', 'localite'])
            ->when($this->niveau2Id, fn ($q) => $q->where('niveau2_id', $this->niveau2Id))
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhereHas('niveau2', fn ($n2) => $n2->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item, $key) {
                return [
                    'No' => $key + 1,
                    'Niveau 2' => $item->niveau2?->libelle,
                    'Code' => $item->code,
                    'Libelle' => $item->libelle,
                    'Localite' => $item->resolved_localite_libelle,
                    'Actif' => $item->actif ? 'Oui' : 'Non',
                ];
            });
    }

    public function headings(): array
    {
        return ['No', 'Niveau 2', 'Code', 'Libelle', 'Localite', 'Actif'];
    }
}
