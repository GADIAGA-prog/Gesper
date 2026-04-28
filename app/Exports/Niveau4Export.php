<?php

namespace App\Exports;

use App\Models\Niveau4;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Niveau4Export implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected $niveau3Id = null,
        protected $actionId = null,
        protected $localiteId = null,
        protected $search = null
    ) {}

    public function collection()
    {
        return Niveau4::with(['niveau3.localite', 'action', 'localite'])
            ->when($this->niveau3Id, fn ($q) => $q->where('niveau3_id', $this->niveau3Id))
            ->when($this->actionId, fn ($q) => $q->where('action_id', $this->actionId))
            ->when($this->localiteId, function ($q) {
                $localiteId = $this->localiteId;

                $q->where(function ($sub) use ($localiteId) {
                    $sub->where('localite_id', $localiteId)
                        ->orWhereHas('niveau3', fn ($n3) => $n3->where('localite_id', $localiteId));
                });
            })
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhereHas('niveau3', fn ($n3) => $n3->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('action', fn ($a) => $a->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('localite', fn ($l) => $l->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('niveau3.localite', fn ($l) => $l->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item, $key) {
                return [
                    'No' => $key + 1,
                    'Niveau 3' => $item->niveau3?->libelle,
                    'Action' => $item->action?->libelle,
                    'Localite' => $item->resolved_localite_libelle,
                    'Code' => $item->code,
                    'Libelle' => $item->libelle,
                    'Actif' => $item->actif ? 'Oui' : 'Non',
                ];
            });
    }

    public function headings(): array
    {
        return ['No', 'Niveau 3', 'Action', 'Localite', 'Code', 'Libelle', 'Actif'];
    }
}
