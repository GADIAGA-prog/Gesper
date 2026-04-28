<?php

namespace App\Http\Controllers;

use App\Exports\LogementsExport;
use App\Http\Requests\LogementRequest;
use App\Imports\LogementsImport;
use App\Models\Categorie;
use App\Models\Logement;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LogementController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $categorieId = $request->get('categorie_id');
        $enseignant = $request->get('enseignant');
        $enClasse = $request->get('en_classe');

        if (($enClasse === null || $enClasse === '') && $request->filled('type_enseignant')) {
            $enClasse = $request->get('type_enseignant') === 'classe' ? '1' : '0';
        }

        $categories = Categorie::orderBy('libelle')->get();

        $logements = Logement::with('categorie')
            ->when($categorieId, fn ($q) => $q->where('categorie_id', $categorieId))
            ->when($enseignant !== null && $enseignant !== '', fn ($q) => $q->where('enseignant', (bool) $enseignant))
            ->when($enseignant === '1' && $enClasse !== null && $enClasse !== '', function ($q) use ($enClasse) {
                $q->where('type_enseignant', $enClasse === '1' ? 'classe' : 'bureau');
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('montant_logement', 'like', "%{$search}%")
                        ->orWhereHas('categorie', function ($categorie) use ($search) {
                            $categorie->where('code', 'like', "%{$search}%")
                                ->orWhere('libelle', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('id')
            ->get();

        return view('logements.index', compact(
            'logements',
            'categories',
            'search',
            'categorieId',
            'enseignant',
            'enClasse'
        ));
    }

    public function create()
    {
        $logement = new Logement();
        $categories = Categorie::orderBy('libelle')->get();

        return view('logements.form', compact('logement', 'categories'));
    }

    public function store(LogementRequest $request)
    {
        Logement::create([
            'categorie_id' => $request->categorie_id,
            'enseignant' => $request->enseignant,
            'type_enseignant' => $request->type_enseignant,
            'montant_logement' => $request->montant_logement,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('logements.index')
            ->with('success', 'Logement cree avec succes.');
    }

    public function edit(Logement $logement)
    {
        $categories = Categorie::orderBy('libelle')->get();

        return view('logements.form', compact('logement', 'categories'));
    }

    public function update(LogementRequest $request, Logement $logement)
    {
        $logement->update([
            'categorie_id' => $request->categorie_id,
            'enseignant' => $request->enseignant,
            'type_enseignant' => $request->type_enseignant,
            'montant_logement' => $request->montant_logement,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('logements.index')
            ->with('success', 'Logement modifie avec succes.');
    }

    public function destroy(Logement $logement)
    {
        $logement->delete();

        return redirect()
            ->route('logements.index')
            ->with('success', 'Logement supprime avec succes.');
    }

    public function export(Request $request)
    {
        $enClasse = $request->get('en_classe');

        if (($enClasse === null || $enClasse === '') && $request->filled('type_enseignant')) {
            $enClasse = $request->get('type_enseignant') === 'classe' ? '1' : '0';
        }

        return Excel::download(
            new LogementsExport(
                $request->get('categorie_id'),
                $request->get('enseignant'),
                $enClasse,
                $request->get('search')
            ),
            'logements.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ], [
            'file.required' => 'Veuillez choisir un fichier.',
            'file.mimes' => 'Le fichier doit etre au format xlsx, xls ou csv.',
        ]);

        $import = new LogementsImport();
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('logements.index')
            ->with(
                'success',
                "Import termine : {$import->imported} ligne(s) traitee(s), {$import->created} creee(s), {$import->updated} mise(s) a jour, {$import->skipped} ignoree(s)."
            );
    }
}
