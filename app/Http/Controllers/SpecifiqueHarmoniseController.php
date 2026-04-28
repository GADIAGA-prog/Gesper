<?php

namespace App\Http\Controllers;

use App\Exports\SpecifiquesHarmonisesExport;
use App\Http\Requests\SpecifiqueHarmoniseRequest;
use App\Imports\SpecifiquesHarmonisesImport;
use App\Models\Emploi;
use App\Models\SpecifiqueHarmonise;
use App\Models\Zone;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SpecifiqueHarmoniseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $emploiCode = $request->get('emploi_code');
        $zoneCode = $request->get('zone_code');

        $emplois = Emploi::orderBy('libelle')->get();
        $zones = Zone::orderBy('libelle')->get();

        $specifiquesHarmonises = SpecifiqueHarmonise::with(['emploi', 'zone'])
            ->when($emploiCode, fn($q) => $q->where('emploi_code', $emploiCode))
            ->when($zoneCode, fn($q) => $q->where('zone_code', $zoneCode))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('montant_specifique_harmonise', 'like', "%{$search}%")
                        ->orWhere('emploi_code', 'like', "%{$search}%")
                        ->orWhere('zone_code', 'like', "%{$search}%")
                        ->orWhereHas('emploi', fn($e) => $e->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('zone', fn($z) => $z->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        return view('specifiques_harmonises.index', compact(
            'specifiquesHarmonises',
            'emplois',
            'zones',
            'search',
            'emploiCode',
            'zoneCode'
        ));
    }

    public function create()
    {
        $specifiqueHarmonise = new SpecifiqueHarmonise();
        $emplois = Emploi::orderBy('libelle')->get();
        $zones = Zone::orderBy('libelle')->get();

        return view('specifiques_harmonises.form', compact('specifiqueHarmonise', 'emplois', 'zones'));
    }

    public function store(SpecifiqueHarmoniseRequest $request)
    {
        SpecifiqueHarmonise::create([
            'emploi_code' => $request->emploi_code,
            'zone_code' => $request->zone_code,
            'montant_specifique_harmonise' => $request->montant_specifique_harmonise,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('specifiques_harmonises.index')
            ->with('success', 'Spécifique harmonisé créé avec succès.');
    }

    public function edit(SpecifiqueHarmonise $specifique_harmonise)
    {
        $emplois = Emploi::orderBy('libelle')->get();
        $zones = Zone::orderBy('libelle')->get();

        return view('specifiques_harmonises.form', [
            'specifiqueHarmonise' => $specifique_harmonise,
            'emplois' => $emplois,
            'zones' => $zones,
        ]);
    }

    public function update(SpecifiqueHarmoniseRequest $request, SpecifiqueHarmonise $specifique_harmonise)
    {
        $specifique_harmonise->update([
            'emploi_code' => $request->emploi_code,
            'zone_code' => $request->zone_code,
            'montant_specifique_harmonise' => $request->montant_specifique_harmonise,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('specifiques_harmonises.index')
            ->with('success', 'Spécifique harmonisé modifié avec succès.');
    }

    public function destroy(SpecifiqueHarmonise $specifique_harmonise)
    {
        $specifique_harmonise->delete();

        return redirect()
            ->route('specifiques_harmonises.index')
            ->with('success', 'Spécifique harmonisé supprimé avec succès.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new SpecifiquesHarmonisesExport(
                $request->get('emploi_code'),
                $request->get('zone_code'),
                $request->get('search')
            ),
            'specifiques_harmonises.xlsx'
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

        $import = new SpecifiquesHarmonisesImport();
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('specifiques_harmonises.index')
            ->with('success', "Import terminé : {$import->imported} ligne(s) importée(s), {$import->skipped} ligne(s) ignorée(s).");
    }
}
