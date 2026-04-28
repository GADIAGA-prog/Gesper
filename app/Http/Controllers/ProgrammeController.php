<?php

namespace App\Http\Controllers;

use App\Models\Programme;
use Illuminate\Http\Request;

use App\Exports\ProgrammesExport;
use App\Imports\ProgrammesImport;

use Maatwebsite\Excel\Facades\Excel;

class ProgrammeController extends Controller
{

    public function index()
    {

        $items = Programme::orderBy('code')->get();

        return view('programmes.index', compact('items'));
    }


    public function create()
    {

        $title = "Nouveau programme";

        return view('programmes.form', compact('title'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'code' => 'required|unique:programmes',
            'libelle' => 'required'
        ]);

        Programme::create($request->all());

        return redirect()->route('programmes.index')
            ->with('success', 'Programme créé');
    }


    public function edit(Programme $programme)
    {

        $title = "Modifier programme";

        return view('programmes.form', [
            'title' => $title,
            'programme' => $programme
        ]);
    }


    public function update(Request $request, Programme $programme)
    {

        $request->validate([
            'code' => 'required|unique:programmes,code,' . $programme->id,
            'libelle' => 'required'
        ]);

        $programme->update($request->all());

        return redirect()->route('programmes.index')
            ->with('success', 'Programme modifié');
    }


    public function destroy(Programme $programme)
    {

        $programme->delete();

        return redirect()->route('programmes.index')
            ->with('success', 'Programme supprimé');
    }


    public function export()
    {

        return Excel::download(new ProgrammesExport, 'programmes.xlsx');
    }


    public function import(Request $request)
    {

        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        Excel::import(new ProgrammesImport, $request->file('file'));

        return redirect()->route('programmes.index')
            ->with('success', 'Import terminé');
    }
}
