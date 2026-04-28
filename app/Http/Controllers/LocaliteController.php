<?php

namespace App\Http\Controllers;

use App\Exports\LocalitesExport;
use App\Http\Requests\LocaliteRequest;
use App\Imports\LocalitesImport;
use App\Models\Localite;
use App\Models\Zone;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LocaliteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $zoneId = $request->get('zone_id');

        $localites = Localite::with('zone')
            ->when($zoneId, fn($q) => $q->where('zone_id', $zoneId))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhere('region', 'like', "%{$search}%")
                        ->orWhere('provinces', 'like', "%{$search}%")
                        ->orWhereHas('zone', fn($z) => $z->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        $zones = Zone::orderBy('libelle')->get();

        return view('localites.index', compact('localites', 'zones', 'search', 'zoneId'));
    }

    public function create()
    {
        $localite = new Localite();
        $zones = Zone::orderBy('libelle')->get();

        return view('localites.form', compact('localite', 'zones'));
    }

    public function store(LocaliteRequest $request)
    {
        Localite::create([
            'zone_id' => $request->zone_id,
            'code' => $request->code,
            'libelle' => $request->libelle,
            'region' => $request->region,
            'provinces' => $request->provinces,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('localites.index')
            ->with('success', 'Localité créée avec succès.');
    }

    public function edit(Localite $localite)
    {
        $zones = Zone::orderBy('libelle')->get();

        return view('localites.form', compact('localite', 'zones'));
    }

    public function update(LocaliteRequest $request, Localite $localite)
    {
        $localite->update([
            'zone_id' => $request->zone_id,
            'code' => $request->code,
            'libelle' => $request->libelle,
            'region' => $request->region,
            'provinces' => $request->provinces,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('localites.index')
            ->with('success', 'Localité modifiée avec succès.');
    }

    public function destroy(Localite $localite)
    {
        $localite->delete();

        return redirect()
            ->route('localites.index')
            ->with('success', 'Localité supprimée avec succès.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new LocalitesExport($request->get('zone_id'), $request->get('search')),
            'localites.xlsx'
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

        $import = new LocalitesImport();
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('localites.index')
            ->with('success', "Import terminé : {$import->imported} ligne(s) importée(s), {$import->skipped} ligne(s) ignorée(s).");
    }
}
