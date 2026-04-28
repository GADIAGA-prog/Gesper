<?php

namespace App\Http\Controllers;

use App\Exports\FonctionsExport;
use App\Imports\FonctionsImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Fonction;
use Illuminate\Http\Request;

class FonctionController extends Controller
{
    public function index()
    {
        $items = Fonction::orderByRaw('CAST(code AS UNSIGNED) ASC')->get();

        return view('fonctions.index', compact('items'));
    }

    public function create()
    {
        return view('fonctions.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:fonctions',
            'libelle' => 'required',
            'indemnite' => 'nullable|numeric',
        ]);

        Fonction::create($request->all());

        return redirect()->route('fonctions.index')
            ->with('success', 'Fonction créée.');
    }

    public function edit(Fonction $fonction)
    {
        return view('fonctions.form', compact('fonction'));
    }

    public function update(Request $request, Fonction $fonction)
    {
        $request->validate([
            'code' => 'required|unique:fonctions,code,' . $fonction->id,
            'libelle' => 'required',
            'indemnite' => 'nullable|numeric',
        ]);

        $fonction->update($request->all());

        return redirect()->route('fonctions.index')
            ->with('success', 'Fonction modifiée.');
    }

    public function destroy(Fonction $fonction)
    {
        $fonction->delete();

        return back()->with('success', 'Fonction supprimée.');
    }

    public function export()
    {
        return Excel::download(new FonctionsExport, 'fonctions.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new FonctionsImport, $request->file('file'));

        return back()->with('success', 'Import réussi');
    }
}
