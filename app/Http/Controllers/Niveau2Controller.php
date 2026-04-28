<?php

namespace App\Http\Controllers;

use App\Exports\Niveau2Export;
use App\Http\Requests\Niveau2Request;
use App\Imports\Niveau2Import;
use App\Models\Niveau1;
use App\Models\Niveau2;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class Niveau2Controller extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $niveau1Id = $request->get('niveau1_id');

        $niveaux1 = Niveau1::orderBy('libelle')->get();

        $niveaux2 = Niveau2::with('niveau1')
            ->when($niveau1Id, fn($q) => $q->where('niveau1_id', $niveau1Id))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhereHas('niveau1', fn($n1) => $n1->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        return view('niveau2.index', compact('niveaux2', 'niveaux1', 'search', 'niveau1Id'));
    }

    public function create()
    {
        $niveau2 = new Niveau2();
        $niveaux1 = Niveau1::orderBy('libelle')->get();

        return view('niveau2.form', compact('niveau2', 'niveaux1'));
    }

    public function store(Niveau2Request $request)
    {
        Niveau2::create([
            'niveau1_id' => $request->niveau1_id,
            'code' => $request->code,
            'libelle' => $request->libelle,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('niveau2.index')
            ->with('success', 'Niveau 2 créé avec succès.');
    }

    public function edit(Niveau2 $niveau2)
    {
        $niveaux1 = Niveau1::orderBy('libelle')->get();

        return view('niveau2.form', compact('niveau2', 'niveaux1'));
    }

    public function update(Niveau2Request $request, Niveau2 $niveau2)
    {
        $niveau2->update([
            'niveau1_id' => $request->niveau1_id,
            'code' => $request->code,
            'libelle' => $request->libelle,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('niveau2.index')
            ->with('success', 'Niveau 2 modifié avec succès.');
    }

    public function destroy(Niveau2 $niveau2)
    {
        if ($niveau2->niveaux3()->exists()) {
            return redirect()
                ->route('niveau2.index')
                ->with('error', 'Suppression impossible : ce niveau 2 est déjà utilisé dans le niveau 3.');
        }

        $niveau2->delete();

        return redirect()
            ->route('niveau2.index')
            ->with('success', 'Niveau 2 supprimé avec succès.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new Niveau2Export($request->get('niveau1_id'), $request->get('search')),
            'groupage_niveau2.xlsx'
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

        $import = new Niveau2Import();
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('niveau2.index')
            ->with('success', "Import terminé : {$import->imported} ligne(s) importée(s), {$import->skipped} ligne(s) ignorée(s).");
    }
}