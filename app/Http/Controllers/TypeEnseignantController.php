<?php

namespace App\Http\Controllers;

use App\Models\TypeEnseignant;
use Illuminate\Http\Request;

use App\Exports\TypeEnseignantsExport;
use App\Imports\TypeEnseignantsImport;
use Maatwebsite\Excel\Facades\Excel;

class TypeEnseignantController extends Controller
{
    public function index()
    {
        $types = TypeEnseignant::orderByRaw('CAST(code AS UNSIGNED), code')->get();
        return view('type_enseignants.index', compact('types'));
    }

    public function create()
    {
        return view('type_enseignants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:type_enseignants,code',
            'libelle' => 'required',
        ]);

        TypeEnseignant::create($request->only('code', 'libelle'));

        return redirect()->route('type-enseignants.index')->with('success', 'Créé.');
    }

    public function edit(TypeEnseignant $type_enseignant)
    {
        return view('type_enseignants.edit', compact('type_enseignant'));
    }

    public function update(Request $request, TypeEnseignant $type_enseignant)
    {
        $request->validate([
            'code' => 'required|unique:type_enseignants,code,' . $type_enseignant->id,
            'libelle' => 'required',
        ]);

        $type_enseignant->update($request->only('code', 'libelle'));

        return redirect()->route('type-enseignants.index')->with('success', 'Modifié.');
    }

    public function destroy(TypeEnseignant $type_enseignant)
    {
        $type_enseignant->delete();
        return back()->with('success', 'Supprimé.');
    }

    public function export()
    {
        return Excel::download(new TypeEnseignantsExport(), 'type_enseignants.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new TypeEnseignantsImport(), $request->file('file'));

        return back()->with('success', 'Import terminé.');
    }
}
