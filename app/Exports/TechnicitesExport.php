<?php

namespace App\Exports;

use App\Models\Technicite;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TechnicitesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected $echelleCode = null,
        protected $search = null
    ) {}

    public function collection()
    {
        return Technicite::with(['echelle.categorie'])
            ->when($this->echelleCode, fn($q) => $q->where('echelle_code', $this->echelleCode))
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('montant_technicite', 'like', "%{$search}%")
                        ->orWhere('echelle_code', 'like', "%{$search}%")
                        ->orWhereHas('echelle', fn($e) => $e->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('echelle.categorie', fn($c) => $c->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item, $key) {
                return [
                    'N°' => $key + 1,
                    'Libellé catégorie' => $item->echelle?->categorie?->libelle,
                    'Libellé échelle' => $item->echelle?->libelle,
                    'Montant' => $item->montant_technicite,
                    'Actif' => $item->actif ? 'Oui' : 'Non',
                ];
            });
    }

    public function headings(): array
    {
        return ['N°', 'Libellé catégorie', 'Libellé échelle', 'Montant', 'Actif'];
    }
}
