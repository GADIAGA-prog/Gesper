<?php

namespace App\Http\Controllers;

use App\Exports\TechnicitesExport;
use App\Http\Requests\TechniciteRequest;
use App\Imports\TechnicitesImport;
use App\Models\Echelle;
use App\Models\Technicite;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TechniciteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $echelleCode = $request->get('echelle_code');

        $echelles = Echelle::with('categorie')
            ->orderBy('libelle')
            ->get();

        $technicites = Technicite::with(['echelle.categorie'])
            ->when($echelleCode, fn($q) => $q->where('echelle_code', $echelleCode))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('montant_technicite', 'like', "%{$search}%")
                        ->orWhere('echelle_code', 'like', "%{$search}%")
                        ->orWhereHas('echelle', fn($e) => $e->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('echelle.categorie', fn($c) => $c->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        return view('technicites.index', compact(
            'technicites',
            'echelles',
            'search',
            'echelleCode'
        ));
    }

    public function create()
    {
        $technicite = new Technicite();
        $echelles = Echelle::with('categorie')
            ->orderBy('libelle')
            ->get();

        return view('technicites.form', compact('technicite', 'echelles'));
    }

    public function store(TechniciteRequest $request)
    {
        Technicite::create([
            'echelle_code' => $request->echelle_code,
            'montant_technicite' => $request->montant_technicite,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('technicites.index')
            ->with('success', 'Technicité créée avec succès.');
    }

    public function edit(Technicite $technicite)
    {
        $echelles = Echelle::with('categorie')
            ->orderBy('libelle')
            ->get();

        return view('technicites.form', compact('technicite', 'echelles'));
    }

    public function update(TechniciteRequest $request, Technicite $technicite)
    {
        $technicite->update([
            'echelle_code' => $request->echelle_code,
            'montant_technicite' => $request->montant_technicite,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('technicites.index')
            ->with('success', 'Technicité modifiée avec succès.');
    }

    public function destroy(Technicite $technicite)
    {
        $technicite->delete();

        return redirect()
            ->route('technicites.index')
            ->with('success', 'Technicité supprimée avec succès.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new TechnicitesExport(
                $request->get('echelle_code'),
                $request->get('search')
            ),
            'technicites.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ], [
            'file.required' => 'Veuillez choisir un fichier.',
            'file.mimes' => 'Le fichier doit être au format xlsx, xls ou csv.',
        ]);

        $import = new TechnicitesImport();
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('technicites.index')
            ->with('success', "Import terminé : {$import->imported} ligne(s) importée(s), {$import->skipped} ligne(s) ignorée(s).");
    }
}
