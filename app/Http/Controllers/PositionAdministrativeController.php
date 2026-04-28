<?php

namespace App\Http\Controllers;

use App\Exports\PositionsAdministrativesExport;
use App\Http\Requests\PositionAdministrativeRequest;
use App\Imports\PositionsAdministrativesImport;
use App\Models\PositionAdministrative;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PositionAdministrativeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $nature = $request->get('nature');

        $positionsAdministratives = PositionAdministrative::query()
            ->when($nature, fn($q) => $q->where('nature', $nature))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhere('nature', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get();

        return view('positions_administratives.index', compact(
            'positionsAdministratives',
            'search',
            'nature'
        ));
    }

    public function create()
    {
        $positionAdministrative = new PositionAdministrative();

        return view('positions_administratives.form', compact('positionAdministrative'));
    }

    public function store(PositionAdministrativeRequest $request)
    {
        PositionAdministrative::create([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'nature' => $request->nature,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('positions-administratives.index')
            ->with('success', 'Position administrative créée avec succès.');
    }

    public function edit(PositionAdministrative $position_administrative)
    {
        $positionAdministrative = $position_administrative;

        return view('positions_administratives.form', compact('positionAdministrative'));
    }

    public function update(PositionAdministrativeRequest $request, PositionAdministrative $position_administrative)
    {
        $position_administrative->update([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'nature' => $request->nature,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('positions-administratives.index')
            ->with('success', 'Position administrative modifiée avec succès.');
    }

    public function destroy(PositionAdministrative $position_administrative)
    {
        $position_administrative->delete();

        return redirect()
            ->route('positions-administratives.index')
            ->with('success', 'Position administrative supprimée avec succès.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new PositionsAdministrativesExport(
                $request->get('search'),
                $request->get('nature')
            ),
            'positions_administratives.xlsx'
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

        $import = new PositionsAdministrativesImport();
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('positions-administratives.index')
            ->with('success', "Import terminé : {$import->imported} ligne(s) importée(s), {$import->skipped} ligne(s) ignorée(s).");
    }
}
