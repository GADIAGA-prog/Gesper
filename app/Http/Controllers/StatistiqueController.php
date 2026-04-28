<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Support\AgentBudgetReport;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    public function effectifs()
    {
        $statsBySexe = Agent::query()
            ->select('sexe', DB::raw('COUNT(*) as total'))
            ->groupBy('sexe')
            ->orderBy('sexe')
            ->get();

        $statsByNature = Agent::query()
            ->leftJoin('positions_administratives', 'positions_administratives.id', '=', 'agents.position_id')
            ->select(
                DB::raw("COALESCE(positions_administratives.nature, 'non_renseignee') as nature"),
                DB::raw('COUNT(agents.id) as total')
            )
            ->groupBy('nature')
            ->orderBy('nature')
            ->get();

        $statsByNiveau4 = Agent::query()
            ->leftJoin('niveau3', 'niveau3.id', '=', 'agents.niveau3_id')
            ->leftJoin('niveau4', 'niveau4.id', '=', 'agents.niveau4_id')
            ->select(
                DB::raw("COALESCE(niveau4.libelle, niveau3.libelle, 'Non renseigne') as niveau4"),
                DB::raw('COUNT(agents.id) as total')
            )
            ->groupBy('niveau4')
            ->orderBy('niveau4')
            ->get();

        return view('statistiques.effectifs', compact(
            'statsBySexe',
            'statsByNature',
            'statsByNiveau4'
        ));
    }

    public function budget()
    {
        $agents = Agent::with([
            'emploi',
            'fonction',
            'indice.echelon.classe.echelle.categorie',
            'niveau3.localite',
            'niveau4.action.programme',
            'localiteItem.zone',
        ])->get();

        $rows = AgentBudgetReport::rows($agents);
        $totals = AgentBudgetReport::totals($rows);

        $si = $totals['solde_indiciaire'] * 12;
        $ir = $totals['ir'] * 12;
        $cm = 0.0;
        $it = $totals['technicite'] * 12;
        $carfo = $totals['carfo'] * 12;
        $af = $totals['allocation_familiale'] * 12;
        $base = $si + $ir + $cm + $it + $carfo;

        $f = $base * 0.03;
        $g = (($base + $f) * 0.03) + $f;
        $h = (($base + $g) * 0.03) + $g;
        $i1 = $af * 0.05;
        $i2 = (($af + $i1) * 0.05) + $i1;
        $i3 = (($af + $i2) * 0.05) + $i2;

        $provisions = [
            'a' => $si * 0.03,
            'b' => $ir * 0.03,
            'c' => $cm * 0.03,
            'd' => $it * 0.03,
            'e' => $carfo * 0.03,
            'f' => $f,
            'g' => $g,
            'h' => $h,
            'i1' => $i1,
            'i2' => $i2,
            'i3' => $i3,
            'tg1' => $totals['incidence_annuelle'] + $f + $i1,
            'tg2' => $totals['incidence_annuelle'] + $g + $i2,
            'tg3' => $totals['incidence_annuelle'] + $h + $i3,
        ];

        return view('statistiques.budget', compact('totals', 'provisions'));
    }
}
