<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Support\Carbon;

class SortieController extends Controller
{
    public function temporaires()
    {
        $agents = Agent::with(['position', 'emploi', 'niveau3.localite', 'niveau4', 'localiteItem.zone'])
            ->whereHas('position', fn ($query) => $query->where('nature', 'sortie_temporaire'))
            ->orderBy('nom')
            ->orderBy('prenoms')
            ->get();

        $title = 'Sorties temporaires';
        $emptyMessage = 'Aucun agent en sortie temporaire.';

        return view('sorties.index', compact('agents', 'title', 'emptyMessage'));
    }

    public function definitives()
    {
        $today = Carbon::today()->toDateString();

        $agents = Agent::with(['position', 'emploi', 'niveau3.localite', 'niveau4', 'localiteItem.zone'])
            ->where(function ($query) use ($today) {
                $query->whereHas('position', fn ($position) => $position->where('nature', 'sortie_definitive'))
                    ->orWhere(function ($retirement) use ($today) {
                        $retirement->whereNotNull('date_retraite')
                            ->whereDate('date_retraite', '<=', $today);
                    });
            })
            ->orderBy('nom')
            ->orderBy('prenoms')
            ->get();

        $title = 'Sorties definitives';
        $emptyMessage = 'Aucun agent en sortie definitive.';

        return view('sorties.index', compact('agents', 'title', 'emptyMessage'));
    }
}
