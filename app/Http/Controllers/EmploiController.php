<?php

namespace App\Http\Controllers;

use App\Models\Emploi;
use Illuminate\Http\Request;

use App\Exports\EmploisExport;
use App\Imports\EmploisImport;
use Maatwebsite\Excel\Facades\Excel;

class EmploiController extends Controller
{

    public function index()
    {
        $emplois = Emploi::orderBy('code')->get();

        return view('emplois.index', compact('emplois'));
    }


    public function create()
    {
        $title = "Créer un emploi";
        $emploi = new Emploi();

        $action = route('emplois.store');
        $method = 'POST';

        return view('emplois.form', compact(
            'title',
            'emploi',
            'action',
            'method'
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:emplois',
            'libelle' => 'required'
        ]);

        Emploi::create([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'enseignant' => $request->enseignant ?? 0,
            'actif' => $request->actif ?? 0
        ]);

        return redirect()
            ->route('emplois.index')
            ->with('success', 'Emploi créé');
    }


    public function edit(Emploi $emploi)
    {
        $title = "Modifier emploi";

        $action = route('emplois.update', $emploi);
        $method = 'PUT';

        return view('emplois.form', compact(
            'title',
            'emploi',
            'action',
            'method'
        ));
    }


    public function update(Request $request, Emploi $emploi)
    {
        $request->validate([
            'code' => 'required|unique:emplois,code,' . $emploi->id,
            'libelle' => 'required'
        ]);

        $emploi->update([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'enseignant' => $request->enseignant ?? 0,
            'actif' => $request->actif ?? 0
        ]);

        return redirect()
            ->route('emplois.index')
            ->with('success', 'Emploi modifié');
    }


    public function destroy(Emploi $emploi)
    {
        $emploi->delete();

        return redirect()
            ->route('emplois.index')
            ->with('success', 'Emploi supprimé');
    }


    public function export()
    {
        return Excel::download(
            new EmploisExport,
            'emplois.xlsx'
        );
    }


    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(
            new EmploisImport,
            $request->file('file')
        );

        return back()->with(
            'success',
            'Import réussi'
        );
    }
}
