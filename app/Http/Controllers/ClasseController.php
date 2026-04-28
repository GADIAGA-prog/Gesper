<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Echelle;
use Illuminate\Http\Request;

use App\Exports\ClassesExport;
use App\Imports\ClassesImport;

use Maatwebsite\Excel\Facades\Excel;

class ClasseController extends Controller
{
    public function index()
    {
        $items = Classe::with('echelle')
            ->orderBy('code')
            ->get();

        return view('classes.index', compact('items'));
    }

    public function create()
    {
        $title = "Nouvelle classe";
        $echelles = Echelle::orderBy('code')->get();

        return view('classes.form', compact('title', 'echelles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'echelle_id' => 'required',
            'code' => 'required|unique:classes',
            'libelle' => 'required'
        ]);

        Classe::create($request->all());

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe créée avec succès');
    }

    public function edit(Classe $class)
    {
        $title = "Modifier classe";
        $echelles = Echelle::orderBy('code')->get();

        return view('classes.form', [
            'title' => $title,
            'classe' => $class,
            'echelles' => $echelles
        ]);
    }

    public function update(Request $request, Classe $class)
    {
        $request->validate([
            'echelle_id' => 'required',
            'code' => 'required|unique:classes,code,' . $class->id,
            'libelle' => 'required'
        ]);

        $class->update($request->all());

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe modifiée avec succès');
    }

    public function destroy(Classe $class)
    {
        $class->delete();

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe supprimée');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL
    |--------------------------------------------------------------------------
    */

    public function export()
    {
        return Excel::download(new ClassesExport, 'classes.xlsx');
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT EXCEL
    |--------------------------------------------------------------------------
    */

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        Excel::import(
            new ClassesImport,
            $request->file('file')
        );

        return redirect()->route('classes.index')
            ->with('success', 'Import réussi');
    }
}