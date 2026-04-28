<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Support\AgentBudgetReport;

class BaseSalaireController extends Controller
{
    public function index()
    {
        $agents = Agent::with([
            'emploi',
            'fonction',
            'position',
            'indice.echelon.classe.echelle.categorie',
            'niveau3.localite',
            'niveau4.action.programme',
            'localiteItem.zone',
        ])->orderBy('matricule')->get();

        $rows = AgentBudgetReport::rows($agents);
        $totals = AgentBudgetReport::totals($rows);

        return view('base_salaire.index', compact('rows', 'totals'));
    }
}
