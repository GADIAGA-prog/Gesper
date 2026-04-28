<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Support\Facades\DB;
use App\Exports\TableauIIExport;
use Maatwebsite\Excel\Facades\Excel;

class TableauIIController extends Controller
{
   public function index()
{
    $data = Agent::select(
            'categories.code as categorie',
            'echelles.code as echelle',
            'classes.code as classe',
            'echelons.code as echelon',
            'indices.indice',
            DB::raw('COUNT(agents.id) as effectif'),
            DB::raw('SUM(indices.solde_indiciaire) as total_solde'),
            DB::raw('SUM(indices.ir) as total_ir'),
            DB::raw('SUM(indices.carfo) as total_carfo'),
            DB::raw('SUM(agents.exploitation_reseau) as total_exploitation')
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
        ->orderBy('categories.code')
        ->orderBy('echelles.code')
        ->orderBy('classes.code')
        ->orderBy('echelons.code')
        ->get();

    $totaux = [
        'effectif' => $data->sum('effectif'),
        'solde' => $data->sum('total_solde'),
        'ir' => $data->sum('total_ir'),
        'carfo' => $data->sum('total_carfo'),
        'exploitation' => $data->sum('total_exploitation')
    ];

    return view('tableau_ii.index', compact('data','totaux'));
} 

public function export()
{
    return Excel::download(new TableauIIExport,'tableau_ii.xlsx');
}
}