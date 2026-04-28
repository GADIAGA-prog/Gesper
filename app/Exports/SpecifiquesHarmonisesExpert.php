<?php

namespace App\Exports;

use App\Models\SpecifiqueHarmonise;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SpecifiquesHarmonisesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected $emploiCode = null,
        protected $zoneCode = null,
        protected $search = null
    ) {}

    public function collection()
    {
        return SpecifiqueHarmonise::with(['emploi', 'zone'])
            ->when($this->emploiCode, fn($q) => $q->where('emploi_code', $this->emploiCode))
            ->when($this->zoneCode, fn($q) => $q->where('zone_code', $this->zoneCode))
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('montant_specifique_harmonise', 'like', "%{$search}%")
                        ->orWhere('emploi_code', 'like', "%{$search}%")
                        ->orWhere('zone_code', 'like', "%{$search}%")
                        ->orWhereHas('emploi', fn($e) => $e->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('zone', fn($z) => $z->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item, $key) {
                return [
                    'N°' => $key + 1,
                    'Code emploi' => $item->emploi_code,
                    'Emploi' => $item->emploi?->libelle,
                    'Code zone' => $item->zone_code,
                    'Zone' => $item->zone?->libelle,
                    'Montant spécifique harmonisé' => $item->montant_specifique_harmonise,
                    'Actif' => $item->actif ? 'Oui' : 'Non',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'N°',
            'Code emploi',
            'Emploi',
            'Code zone',
            'Zone',
            'Montant spécifique harmonisé',
            'Actif',
        ];
    }
}
