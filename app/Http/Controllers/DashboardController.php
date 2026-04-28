<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Agent;
use App\Models\Localite;
use App\Models\Programme;
use App\Models\Structure;
use App\Models\User;
use App\Support\AgentBudgetReport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $stats = [
            'agents' => Agent::count(),
            'users' => User::count(),
            'structures' => Structure::count(),
            'programmes' => Programme::count(),
            'actions' => Action::count(),
            'localites' => Localite::count(),
            'sorties_temporaires' => Agent::query()
                ->whereHas('position', fn ($query) => $query->where('nature', 'sortie_temporaire'))
                ->count(),
            'sorties_definitives' => Agent::query()
                ->where(function ($query) use ($today) {
                    $query->whereHas('position', fn ($position) => $position->where('nature', 'sortie_definitive'))
                        ->orWhere(function ($retirement) use ($today) {
                            $retirement->whereNotNull('date_retraite')
                                ->whereDate('date_retraite', '<=', $today);
                        });
                })
                ->count(),
        ];

        $distributionBySexe = Agent::query()
            ->selectRaw("COALESCE(sexe, 'NR') as label, COUNT(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $distributionByNature = Agent::query()
            ->leftJoin('positions_administratives', 'positions_administratives.id', '=', 'agents.position_id')
            ->selectRaw("COALESCE(positions_administratives.nature, 'non_renseignee') as label, COUNT(agents.id) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $distributionByNiveau4 = Agent::query()
            ->leftJoin('niveau3', 'niveau3.id', '=', 'agents.niveau3_id')
            ->leftJoin('niveau4', 'niveau4.id', '=', 'agents.niveau4_id')
            ->selectRaw("COALESCE(niveau4.libelle, niveau3.libelle, 'Non renseigne') as label, COUNT(agents.id) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $recentAgents = Agent::with(['emploi', 'niveau3.localite', 'niveau4', 'localiteItem.zone'])
            ->latest()
            ->take(6)
            ->get();

        $budgetRows = AgentBudgetReport::rows(
            Agent::with([
                'emploi',
                'fonction',
                'indice.echelon.classe.echelle.categorie',
                'niveau3.localite',
                'niveau4.action.programme',
                'localiteItem.zone',
                'structure.programme',
                'structure.action',
            ])->get()
        );

        $budgetTotals = AgentBudgetReport::totals($budgetRows);
        $averageMonthly = $budgetTotals['effectif'] > 0
            ? $budgetTotals['total_mensuel'] / $budgetTotals['effectif']
            : 0;

        return view('dashboard', compact(
            'stats',
            'distributionBySexe',
            'distributionByNature',
            'distributionByNiveau4',
            'recentAgents',
            'budgetTotals',
            'averageMonthly'
        ));
    }
}
