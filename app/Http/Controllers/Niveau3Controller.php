<?php

namespace App\Http\Controllers;

use App\Exports\Niveau3Export;
use App\Http\Requests\Niveau3Request;
use App\Imports\Niveau3Import;
use App\Models\Agent;
use App\Models\Localite;
use App\Models\Niveau2;
use App\Models\Niveau3;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class Niveau3Controller extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $niveau2Id = $request->get('niveau2_id');

        $niveaux2 = Niveau2::orderBy('libelle')->get();

        $niveaux3 = Niveau3::with(['niveau2', 'localite'])
            ->when($niveau2Id, fn ($q) => $q->where('niveau2_id', $niveau2Id))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhereHas('niveau2', fn ($n2) => $n2->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        return view('niveau3.index', compact('niveaux3', 'niveaux2', 'search', 'niveau2Id'));
    }

    public function create()
    {
        $niveau3 = new Niveau3();
        $niveaux2 = Niveau2::orderBy('libelle')->get();
        $localites = Localite::orderBy('libelle')->get();

        return view('niveau3.form', compact('niveau3', 'niveaux2', 'localites'));
    }

    public function store(Niveau3Request $request)
    {
        $niveau3 = Niveau3::create([
            'niveau2_id' => $request->niveau2_id,
            'localite_id' => Niveau3::resolveLocaliteId((string) $request->code, $request->localite_id),
            'code' => $request->code,
            'libelle' => $request->libelle,
            'actif' => $request->actif,
        ]);

        $this->syncAgentsForNiveau3($niveau3->fresh(['localite']));

        return redirect()
            ->route('niveau3.index')
            ->with('success', 'Niveau 3 cree avec succes.');
    }

    public function edit(Niveau3 $niveau3)
    {
        $niveaux2 = Niveau2::orderBy('libelle')->get();
        $localites = Localite::orderBy('libelle')->get();

        return view('niveau3.form', compact('niveau3', 'niveaux2', 'localites'));
    }

    public function update(Niveau3Request $request, Niveau3 $niveau3)
    {
        $niveau3->update([
            'niveau2_id' => $request->niveau2_id,
            'localite_id' => Niveau3::resolveLocaliteId((string) $request->code, $request->localite_id),
            'code' => $request->code,
            'libelle' => $request->libelle,
            'actif' => $request->actif,
        ]);

        $this->syncAgentsForNiveau3($niveau3->fresh(['localite']));

        return redirect()
            ->route('niveau3.index')
            ->with('success', 'Niveau 3 modifie avec succes.');
    }

    public function destroy(Niveau3 $niveau3)
    {
        if ($niveau3->niveaux4()->exists()) {
            return redirect()
                ->route('niveau3.index')
                ->with('error', 'Suppression impossible : ce niveau 3 est deja utilise dans le niveau 4.');
        }

        $niveau3->delete();

        return redirect()
            ->route('niveau3.index')
            ->with('success', 'Niveau 3 supprime avec succes.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new Niveau3Export($request->get('niveau2_id'), $request->get('search')),
            'niveau3.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ], [
            'file.required' => 'Veuillez choisir un fichier.',
            'file.mimes' => 'Le fichier doit etre au format xlsx, xls ou csv.',
        ]);

        $import = new Niveau3Import();
        Excel::import($import, $request->file('file'));

        Niveau3::with('localite')->get()->each(fn (Niveau3 $niveau3) => $this->syncAgentsForNiveau3($niveau3));

        return redirect()
            ->route('niveau3.index')
            ->with('success', "Import termine : {$import->imported} ligne(s) importee(s), {$import->skipped} ligne(s) ignoree(s).");
    }

    private function syncAgentsForNiveau3(Niveau3 $niveau3): void
    {
        Agent::query()
            ->where('niveau3_id', $niveau3->id)
            ->with(['niveau3.localite', 'niveau4.localite', 'localiteItem'])
            ->get()
            ->each(function (Agent $agent) {
                $localite = Agent::resolveLocaliteValue($agent->niveau3, $agent->niveau4, $agent->localiteItem);

                $agent->forceFill([
                    'localite_id' => $localite?->id,
                    'localite' => $localite?->libelle,
                ])->saveQuietly();
            });
    }
}
