<?php

namespace App\Exports;

use App\Models\Localite;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LocalitesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected $zoneId = null,
        protected $search = null
    ) {}

    public function collection()
    {
        return Localite::with('zone')
            ->when($this->zoneId, fn($q) => $q->where('zone_id', $this->zoneId))
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('region', 'like', "%{$search}%")
                        ->orWhere('provinces', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhereHas('zone', fn($z) => $z->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item) {
                return [
                    'Region' => $item->region,
                    'Province' => $item->provinces,
                    'Localite' => $item->libelle,
                    'Zone' => $item->zone?->libelle,
                    'Code' => $item->code,
                    'Actif' => $item->actif ? 'Oui' : 'Non',
                ];
            });
    }

    public function headings(): array
    {
        return ['Region', 'Province', 'Localite', 'Zone', 'Code', 'Actif'];
    }
}
