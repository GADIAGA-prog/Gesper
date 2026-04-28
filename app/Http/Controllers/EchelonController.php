<?php

namespace App\Http\Controllers;

use App\Models\Echelon;
use App\Models\Classe;
use Illuminate\Http\Request;

use App\Exports\EchelonsExport;
use App\Imports\EchelonsImport;

use Maatwebsite\Excel\Facades\Excel;

class EchelonController extends Controller
{

    public function index()
    {
        $items = Echelon::with('classe.echelle.categorie')
            ->orderBy('code')
            ->get();

        return view('echelons.index', compact('items'));
    }


    public function create()
    {
        $title = "Nouvel échelon";

        $classes = Classe::with('echelle.categorie')
            ->orderBy('code')
            ->get();

        return view('echelons.form', compact('title', 'classes'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'classe_id' => 'required',
            'code' => 'required',
            'libelle' => 'required'
        ]);

        Echelon::create($request->all());

        return redirect()->route('echelons.index')
            ->with('success', 'Échelon créé');
    }


    public function edit(Echelon $echelon)
    {
        $title = "Modifier échelon";

        $classes = Classe::with('echelle.categorie')
            ->orderBy('code')
            ->get();

        return view('echelons.form', compact('title', 'classes', 'echelon'));
    }


    public function update(Request $request, Echelon $echelon)
    {
        $request->validate([
            'classe_id' => 'required',
            'code' => 'required',
            'libelle' => 'required'
        ]);

        $echelon->update($request->all());

        return redirect()->route('echelons.index')
            ->with('success', 'Échelon modifié');
    }


    public function destroy(Echelon $echelon)
    {
        $echelon->delete();

        return redirect()->route('echelons.index')
            ->with('success', 'Échelon supprimé');
    }


    public function export()
    {
        return Excel::download(new EchelonsExport, 'echelons.xlsx');
    }


    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        Excel::import(new EchelonsImport, $request->file('file'));

        return redirect()->route('echelons.index')
            ->with('success', 'Import réussi');
    }
}