<?php

namespace App\Http\Controllers;

use App\Exports\Niveau4Export;
use App\Http\Requests\Niveau4Request;
use App\Imports\Niveau4Import;
use App\Models\Action;
use App\Models\Agent;
use App\Models\Localite;
use App\Models\Niveau3;
use App\Models\Niveau4;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class Niveau4Controller extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $niveau3Id = $request->get('niveau3_id');
        $actionId = $request->get('action_id');
        $localiteId = $request->get('localite_id');

        $niveaux3 = Niveau3::orderBy('libelle')->get();
        $actions = Action::orderBy('libelle')->get();
        $localites = Localite::orderBy('libelle')->get();

        $niveaux4 = Niveau4::with(['niveau3.localite', 'action', 'localite'])
            ->when($niveau3Id, fn ($q) => $q->where('niveau3_id', $niveau3Id))
            ->when($actionId, fn ($q) => $q->where('action_id', $actionId))
            ->when($localiteId, function ($q) use ($localiteId) {
                $q->where(function ($sub) use ($localiteId) {
                    $sub->where('localite_id', $localiteId)
                        ->orWhereHas('niveau3', fn ($n3) => $n3->where('localite_id', $localiteId));
                });
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('libelle', 'like', "%{$search}%")
                        ->orWhereHas('niveau3', fn ($n3) => $n3->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('action', fn ($a) => $a->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('localite', fn ($l) => $l->where('libelle', 'like', "%{$search}%"))
                        ->orWhereHas('niveau3.localite', fn ($l) => $l->where('libelle', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->get();

        return view('niveau4.index', compact(
            'niveaux4',
            'niveaux3',
            'actions',
            'localites',
            'search',
            'niveau3Id',
            'actionId',
            'localiteId'
        ));
    }

    public function create()
    {
        $niveau4 = new Niveau4();
        $niveaux3 = Niveau3::orderBy('libelle')->get();
        $actions = Action::orderBy('libelle')->get();
        $localites = Localite::orderBy('libelle')->get();

        return view('niveau4.form', compact('niveau4', 'niveaux3', 'actions', 'localites'));
    }

    public function store(Niveau4Request $request)
    {
        $niveau3 = Niveau3::with('localite')->findOrFail($request->niveau3_id);

        $niveau4 = Niveau4::create([
            'niveau3_id' => $request->niveau3_id,
            'action_id' => $request->action_id,
            'localite_id' => Niveau3::resolveLocaliteId((string) $niveau3->code, $request->localite_id),
            'code' => $request->code,
            'libelle' => $request->libelle,
            'actif' => $request->actif,
        ]);

        $this->syncAgentsForNiveau4($niveau4->fresh(['niveau3.localite', 'localite']));

        return redirect()
            ->route('niveau4.index')
            ->with('success', 'Niveau 4 cree avec succes.');
    }

    public function edit(Niveau4 $niveau4)
    {
        $niveaux3 = Niveau3::orderBy('libelle')->get();
        $actions = Action::orderBy('libelle')->get();
        $localites = Localite::orderBy('libelle')->get();

        return view('niveau4.form', compact('niveau4', 'niveaux3', 'actions', 'localites'));
    }

    public function update(Niveau4Request $request, Niveau4 $niveau4)
    {
        $niveau3 = Niveau3::with('localite')->findOrFail($request->niveau3_id);

        $niveau4->update([
            'niveau3_id' => $request->niveau3_id,
            'action_id' => $request->action_id,
            'localite_id' => Niveau3::resolveLocaliteId((string) $niveau3->code, $request->localite_id),
            'code' => $request->code,
            'libelle' => $request->libelle,
            'actif' => $request->actif,
        ]);

        $this->syncAgentsForNiveau4($niveau4->fresh(['niveau3.localite', 'localite']));

        return redirect()
            ->route('niveau4.index')
            ->with('success', 'Niveau 4 modifie avec succes.');
    }

    public function destroy(Niveau4 $niveau4)
    {
        $niveau4->delete();

        return redirect()
            ->route('niveau4.index')
            ->with('success', 'Niveau 4 supprime avec succes.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new Niveau4Export(
                $request->get('niveau3_id'),
                $request->get('action_id'),
                $request->get('localite_id'),
                $request->get('search')
            ),
            'niveau4.xlsx'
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

        $import = new Niveau4Import();
        Excel::import($import, $request->file('file'));

        Niveau4::with(['niveau3.localite', 'localite'])->get()->each(fn (Niveau4 $niveau4) => $this->syncAgentsForNiveau4($niveau4));

        return redirect()
            ->route('niveau4.index')
            ->with('success', "Import termine : {$import->imported} ligne(s) importee(s), {$import->skipped} ligne(s) ignoree(s).");
    }

    private function syncAgentsForNiveau4(Niveau4 $niveau4): void
    {
        Agent::query()
            ->where('niveau4_id', $niveau4->id)
            ->with(['niveau3.localite', 'niveau4.localite', 'localiteItem'])
            ->get()
            ->each(function (Agent $agent) {
                $localite = Agent::resolveLocaliteValue($agent->niveau4?->niveau3 ?? $agent->niveau3, $agent->niveau4, $agent->localiteItem);

                $agent->forceFill([
                    'niveau3_id' => $agent->niveau4?->niveau3_id ?? $agent->niveau3_id,
                    'localite_id' => $localite?->id,
                    'localite' => $localite?->libelle,
                ])->saveQuietly();
            });
    }
}
