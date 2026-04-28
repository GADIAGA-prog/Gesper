<?php

namespace App\Http\Controllers;

use App\Exports\AstreintesExport;
use App\Http\Requests\AstreinteRequest;
use App\Imports\AstreintesImport;
use App\Models\Astreinte;
use App\Models\Emploi;
use App\Models\Zone;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AstreinteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $emploiCode = $request->get('emploi_code');
        $zoneCode = $request->get('zone_code');

        $emplois = Emploi::orderBy('libelle')->get();
        $zones = Zone::orderBy('libelle')->get();

        $astreintes = Astreinte::with(['emploi', 'zone'])
            ->when($emploiCode, fn($q) => $q->where('emploi_code', $emploiCode))
            ->when($zoneCode, fn($q) => $q->where('zone_code', $zoneCode))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('montant_astreinte', 'like', "%{$search}%")
                        ->orWhere('emploi_code', 'like', "%{$search}%")
                        ->orWhere('zone_code', 'like', "%{$search}%")
                        ->orWhereHas('emploi', fn($e) => $e->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('zone', fn($z) => $z->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        return view('astreintes.index', compact(
            'astreintes',
            'emplois',
            'zones',
            'search',
            'emploiCode',
            'zoneCode'
        ));
    }

    public function create()
    {
        $astreinte = new Astreinte();
        $emplois = Emploi::orderBy('libelle')->get();
        $zones = Zone::orderBy('libelle')->get();

        return view('astreintes.form', compact('astreinte', 'emplois', 'zones'));
    }

    public function store(AstreinteRequest $request)
    {
        Astreinte::create([
            'emploi_code' => $request->emploi_code,
            'zone_code' => $request->zone_code,
            'montant_astreinte' => $request->montant_astreinte,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('astreintes.index')
            ->with('success', 'Astreinte créée avec succès.');
    }

    public function edit(Astreinte $astreinte)
    {
        $emplois = Emploi::orderBy('libelle')->get();
        $zones = Zone::orderBy('libelle')->get();

        return view('astreintes.form', compact('astreinte', 'emplois', 'zones'));
    }

    public function update(AstreinteRequest $request, Astreinte $astreinte)
    {
        $astreinte->update([
            'emploi_code' => $request->emploi_code,
            'zone_code' => $request->zone_code,
            'montant_astreinte' => $request->montant_astreinte,
            'actif' => $request->actif,
        ]);

        return redirect()
            ->route('astreintes.index')
            ->with('success', 'Astreinte modifiée avec succès.');
    }

    public function destroy(Astreinte $astreinte)
    {
        $astreinte->delete();

        return redirect()
            ->route('astreintes.index')
            ->with('success', 'Astreinte supprimée avec succès.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new AstreintesExport(
                $request->get('emploi_code'),
                $request->get('zone_code'),
                $request->get('search')
            ),
            'astreintes.xlsx'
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

        $import = new AstreintesImport();
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('astreintes.index')
            ->with('success', "Import terminé : {$import->imported} ligne(s) importée(s), {$import->skipped} ligne(s) ignorée(s).");
    }
}
