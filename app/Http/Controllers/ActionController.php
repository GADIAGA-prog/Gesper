<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Programme;
use Illuminate\Http\Request;

use App\Exports\ActionsExport;
use App\Imports\ActionsImport;

use Maatwebsite\Excel\Facades\Excel;

class ActionController extends Controller
{

    public function index()
    {

        $items = Action::with('programme')
            ->orderBy('code')
            ->get();

        return view('actions.index', compact('items'));
    }


    public function create()
    {

        $title = "Nouvelle action";

        $programmes = Programme::orderBy('code')->get();

        return view('actions.form', compact(
            'title',
            'programmes'
        ));
    }


    public function store(Request $request)
    {

        $request->validate([

            'programme_id' => 'required',
            'code' => 'required|unique:actions',
            'libelle' => 'required'

        ]);

        Action::create($request->all());

        return redirect()->route('actions.index')
            ->with('success', 'Action créée');
    }


    public function edit(Action $action)
    {

        $title = "Modifier action";

        $programmes = Programme::orderBy('code')->get();

        return view('actions.form', [
            'title' => $title,
            'action' => $action,
            'programmes' => $programmes
        ]);
    }


    public function update(Request $request, Action $action)
    {

        $request->validate([

            'programme_id' => 'required',
            'code' => 'required|unique:actions,code,' . $action->id,
            'libelle' => 'required'

        ]);

        $action->update($request->all());

        return redirect()->route('actions.index')
            ->with('success', 'Action modifiée');
    }


    public function destroy(Action $action)
    {

        $action->delete();

        return redirect()->route('actions.index')
            ->with('success', 'Action supprimée');
    }


    public function export()
    {

        return Excel::download(new ActionsExport, 'actions.xlsx');
    }


    public function import(Request $request)
    {

        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        Excel::import(
            new ActionsImport,
            $request->file('file')
        );

        return redirect()->route('actions.index')
            ->with('success', 'Import terminé');
    }
}
