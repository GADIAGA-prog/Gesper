<?php

namespace App\Http\Controllers;

use App\Exports\Niveau1Export;
use App\Http\Requests\Niveau1Request;
use App\Imports\Niveau1Import;
use App\Models\Niveau1;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class Niveau1Controller extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));

        $niveaux1 = Niveau1::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get();

        return view('niveau1.index', compact('niveaux1', 'search'));
    }

    public function create()
    {
        $niveau1 = new Niveau1();

        return view('niveau1.form', compact('niveau1'));
    }

    public function store(Niveau1Request $request)
    {
        Niveau1::create([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('niveau1.index')
            ->with('success', 'Niveau 1 créé avec succès.');
    }

    public function edit(Niveau1 $niveau1)
    {
        return view('niveau1.form', compact('niveau1'));
    }

    public function update(Niveau1Request $request, Niveau1 $niveau1)
    {
        $niveau1->update([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('niveau1.index')
            ->with('success', 'Niveau 1 modifié avec succès.');
    }

    public function destroy(Niveau1 $niveau1)
    {
        if ($niveau1->niveaux2()->exists()) {
            return redirect()
                ->route('niveau1.index')
                ->with('error', 'Suppression impossible : ce niveau 1 est déjà utilisé dans le niveau 2.');
        }

        $niveau1->delete();

        return redirect()
            ->route('niveau1.index')
            ->with('success', 'Niveau 1 supprimé avec succès.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new Niveau1Export($request->get('search')),
            'niveau1.xlsx'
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

        $import = new Niveau1Import();
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('niveau1.index')
            ->with('success', "Import terminé : {$import->imported} ligne(s) importée(s), {$import->skipped} ligne(s) ignorée(s).");
    }
}