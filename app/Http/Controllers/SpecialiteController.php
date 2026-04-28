<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use Illuminate\Http\Request;

use App\Exports\SpecialitesExport;
use App\Imports\SpecialitesImport;
use Maatwebsite\Excel\Facades\Excel;

class SpecialiteController extends Controller
{

    public function index()
    {
        $specialites = Specialite::orderBy('code')->get();

        return view('specialites.index', compact('specialites'));
    }

    public function create()
    {
        return view('specialites.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:specialites',
            'libelle' => 'required'
        ]);

        Specialite::create($request->all());

        return redirect()->route('specialites.index')
            ->with('success', 'Spécialité créée');
    }

    public function edit(Specialite $specialite)
    {
        return view('specialites.edit', compact('specialite'));
    }

    public function update(Request $request, Specialite $specialite)
    {
        $request->validate([
            'code' => 'required|unique:specialites,code,' . $specialite->id,
            'libelle' => 'required'
        ]);

        $specialite->update($request->all());

        return redirect()->route('specialites.index')
            ->with('success', 'Spécialité modifiée');
    }

    public function destroy(Specialite $specialite)
    {
        $specialite->delete();

        return redirect()->route('specialites.index')
            ->with('success', 'Spécialité supprimée');
    }

    public function export()
    {
        return Excel::download(new SpecialitesExport, 'specialites.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new SpecialitesImport, $request->file('file'));

        return back()->with('success', 'Import réussi');
    }
}
