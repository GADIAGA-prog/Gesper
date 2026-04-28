<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class BaseDefinitiveController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));

        $query = Agent::with([
            'emploi',
            'fonction',
            'position',
            'indice.echelon.classe.echelle.categorie',
            'niveau3.localite',
            'niveau4.action.programme',
            'localiteItem.zone',
            'structure.programme',
            'structure.action',
        ]);

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('matricule', 'like', "%{$search}%")
                    ->orWhere('nom', 'like', "%{$search}%")
                    ->orWhere('prenoms', 'like', "%{$search}%");
            });
        }

        $agents = $query->orderBy('nom')
            ->paginate(25)
            ->withQueryString();

        return view('base_definitive.index', compact('agents', 'search'));
    }
}
