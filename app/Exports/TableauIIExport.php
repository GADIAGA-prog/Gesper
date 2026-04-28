<?php

namespace App\Exports;

use App\Models\Agent;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TableauIIExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Agent::select(
                'categories.code as categorie',
                'echelles.code as echelle',
                'classes.code as classe',
                'echelons.code as echelon',
                'indices.indice',
                DB::raw('COUNT(agents.id) as effectif'),
                DB::raw('SUM(indices.solde_indiciaire) as solde'),
                DB::raw('SUM(indices.ir) as ir'),
                DB::raw('SUM(indices.carfo) as carfo'),
                DB::raw('SUM(agents.exploitation_reseau) as exploitation')
            )
            ->join('indices','indices.id','=','agents.indice_id')
            ->join('echelons','echelons.id','=','indices.echelon_id')
            ->join('classes','classes.id','=','echelons.classe_id')
            ->join('echelles','echelles.id','=','classes.echelle_id')
            ->join('categories','categories.id','=','echelles.categorie_id')
            ->groupBy(
                'categories.code',
                'echelles.code',
                'classes.code',
                'echelons.code',
                'indices.indice'
            )
            ->get()
            ->map(function($row){
                return [
                    $row->categorie,
                    $row->echelle,
                    $row->classe,
                    $row->echelon,
                    $row->indice,
                    $row->effectif,
                    $row->solde,
                    $row->ir,
                    $row->carfo,
                    $row->exploitation,
                    $row->solde + $row->ir + $row->exploitation
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Categorie',
            'Echelle',
            'Classe',
            'Echelon',
            'Indice',
            'Effectif',
            'Solde',
            'IR',
            'CARFO',
            'Exploitation',
            'Total Brut'
        ];
    }
}