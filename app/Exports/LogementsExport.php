<?php

namespace App\Exports;

use App\Models\Logement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LogementsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected $categorieId = null,
        protected $enseignant = null,
        protected $enClasse = null,
        protected $search = null
    ) {}

    public function collection()
    {
        return Logement::with('categorie')
            ->when($this->categorieId, fn ($q) => $q->where('categorie_id', $this->categorieId))
            ->when($this->enseignant !== null && $this->enseignant !== '', fn ($q) => $q->where('enseignant', (bool) $this->enseignant))
            ->when($this->enseignant === '1' && $this->enClasse !== null && $this->enClasse !== '', function ($q) {
                $q->where('type_enseignant', $this->enClasse === '1' ? 'classe' : 'bureau');
            })
            ->when($this->search, function ($q) {
                $search = $this->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('montant_logement', 'like', "%{$search}%")
                        ->orWhereHas('categorie', function ($categorie) use ($search) {
                            $categorie->where('code', 'like', "%{$search}%")
                                ->orWhere('libelle', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('id')
            ->get()
            ->map(function ($item) {
                return [
                    'categorie_code' => $item->categorie?->code,
                    'enseignant' => $item->enseignant ? 1 : 0,
                    'en_classe' => $item->enseignant ? ($item->type_enseignant === 'classe' ? 1 : 0) : '',
                    'montant_logement' => $item->montant_logement,
                    'actif' => $item->actif ? 1 : 0,
                ];
            });
    }

    public function headings(): array
    {
        return ['categorie_code', 'enseignant', 'en_classe', 'montant_logement', 'actif'];
    }
}
