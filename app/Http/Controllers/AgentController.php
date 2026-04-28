<?php

namespace App\Http\Controllers;

use App\Exports\AgentsExport;
use App\Imports\AgentsImport;
use App\Models\Agent;
use App\Models\Emploi;
use App\Models\Fonction;
use App\Models\Indice;
use App\Models\Localite;
use App\Models\Niveau3;
use App\Models\Niveau4;
use App\Models\PositionAdministrative;
use App\Models\Specialite;
use App\Models\TypeEnseignement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class AgentController extends Controller
{
    public function index()
    {
        $direction = request('direction', 'asc');
        $search = trim((string) request('search'));

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $agents = Agent::with([
            'emploi',
            'indice.echelon.classe.echelle.categorie',
            'fonction',
            'position',
            'niveau3.localite',
            'niveau4.action.programme',
            'localiteItem.zone',
            'structure.programme',
            'structure.action',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('matricule', 'like', "%{$search}%")
                        ->orWhere('nom', 'like', "%{$search}%")
                        ->orWhere('prenoms', 'like', "%{$search}%");
                });
            })
            ->orderBy('matricule', $direction)
            ->paginate(25)
            ->withQueryString();

        return view('base_definitive.index', compact('agents', 'direction', 'search'));
    }

    public function create()
    {
        return view('agents.form', $this->formData([
            'agent' => new Agent(),
            'title' => 'Nouvel Agent',
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validateAgent($request);
        $agent = Agent::withTrashed()->where('matricule', $data['matricule'])->first();

        if ($agent && $agent->trashed()) {
            $agent->restore();
            $agent->fill($data);
            $agent->save();
        } else {
            Agent::create($data);
        }

        return redirect()->route('base-definitive.index')
            ->with('success', 'Agent cree avec succes.');
    }

    public function edit(Agent $agent)
    {
        return view('agents.form', $this->formData([
            'agent' => $agent,
            'title' => 'Modifier Agent',
        ]));
    }

    public function update(Request $request, Agent $agent)
    {
        $agent->update($this->validateAgent($request, $agent));

        return redirect()->route('base-definitive.index')
            ->with('success', 'Agent modifie avec succes.');
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();

        return back()->with('success', 'Agent supprime avec succes.');
    }

    public function export()
    {
        return Excel::download(new AgentsExport, 'agents.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new AgentsImport, $request->file('file'));

        return back()->with('success', 'Import reussi.');
    }

    private function formData(array $data): array
    {
        return $data + [
            'emplois' => Emploi::orderBy('libelle')->get(),
            'indices' => Indice::with('echelon.classe.echelle')
                ->orderByRaw("CAST(indice AS UNSIGNED) ASC")
                ->get(),
            'fonctions' => Fonction::orderBy('libelle')->get(),
            'positions' => PositionAdministrative::orderBy('libelle')->get(),
            'niveaux3' => Niveau3::with('localite')
                ->orderBy('libelle')
                ->get(),
            'niveaux4' => Niveau4::with(['niveau3', 'action.programme', 'localite'])
                ->orderBy('libelle')
                ->get(),
            'localites' => Localite::with('zone')->orderBy('libelle')->get(),
            'typesEnseignement' => TypeEnseignement::whereIn('code', ['EFPT', 'EG'])
                ->orderByRaw("CASE code WHEN 'EFPT' THEN 1 WHEN 'EG' THEN 2 ELSE 3 END")
                ->get(),
            'specialites' => Specialite::orderBy('libelle')->get(),
        ];
    }

    private function validateAgent(Request $request, ?Agent $agent = null): array
    {
        $agentId = $agent?->id;

        $data = $request->validate([
            'matricule' => [
                'required',
                'string',
                'max:255',
                'regex:/^[0-9]+$/',
                Rule::unique('agents', 'matricule')
                    ->whereNull('deleted_at')
                    ->ignore($agentId),
            ],
            'cle' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z]+$/'],
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'sexe' => 'required|in:M,F',
            'date_naissance' => 'nullable|date',
            'date_integration' => 'nullable|date',
            'date_effet_emploi' => 'nullable|date',
            'emploi_id' => 'nullable|exists:emplois,id',
            'indice_id' => 'nullable|exists:indices,id',
            'fonction_id' => 'nullable|exists:fonctions,id',
            'position_id' => 'nullable|exists:positions_administratives,id',
            'niveau3_id' => 'nullable|exists:niveau3,id',
            'niveau4_id' => 'nullable|exists:niveau4,id',
            'localite_id' => 'nullable|exists:localites,id',
            'type_enseignement_id' => [
                'required',
                Rule::exists('type_enseignements', 'id')->where(function ($query) {
                    $query->whereIn('code', ['EFPT', 'EG']);
                }),
            ],
            'specialite_id' => 'nullable|exists:specialites,id',
            'nb_enfants' => 'nullable|integer|min:0',
            'en_classe' => 'nullable|boolean',
            'allocation_familiale' => 'nullable|numeric|min:0',
            'exploitation_reseau' => 'nullable|numeric|min:0',
            'volume_horaire_du' => 'nullable|numeric|min:0',
            'volume_horaire_assure' => 'nullable|numeric|min:0',
            'distinction_honorifique' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'localite' => 'nullable|string|max:255',
        ]);

        if (isset($data['cle'])) {
            $data['cle'] = strtoupper($data['cle']);
        }

        $emploi = ! empty($data['emploi_id'])
            ? Emploi::query()->select(['id', 'enseignant'])->find($data['emploi_id'])
            : null;
        $niveau4 = ! empty($data['niveau4_id'])
            ? Niveau4::with(['niveau3.localite', 'localite'])->find($data['niveau4_id'])
            : null;
        $niveau3 = $niveau4?->niveau3;

        if (! $niveau3 && ! empty($data['niveau3_id'])) {
            $niveau3 = Niveau3::with('localite')->find($data['niveau3_id']);
        }

        $isEnseignant = (bool) ($emploi?->enseignant);
        $indice = ! empty($data['indice_id'])
            ? Indice::with('echelon.classe.echelle')->find($data['indice_id'])
            : null;
        $resolvedLocalite = Agent::resolveLocaliteValue($niveau3, $niveau4);

        $data['en_classe'] = $isEnseignant && $request->boolean('en_classe');
        $data['statut'] = $data['en_classe'] ? 'En classe' : 'Au bureau';
        $data['structure_id'] = null;
        $data['niveau3_id'] = $niveau3?->id;
        $data['niveau4_id'] = $niveau4?->id;
        $data['localite_id'] = $resolvedLocalite?->id;
        $data['localite'] = $resolvedLocalite?->libelle;
        $data['date_retraite'] = Agent::resolveDateRetraiteValue($data['date_naissance'] ?? null, $indice);
        $data['volume_horaire_du'] = $isEnseignant
            ? (isset($data['volume_horaire_du']) ? (float) $data['volume_horaire_du'] : null)
            : null;
        $data['volume_horaire_assure'] = $isEnseignant
            ? (isset($data['volume_horaire_assure']) ? (float) $data['volume_horaire_assure'] : null)
            : null;
        $data['nb_enfants'] = (int) ($data['nb_enfants'] ?? 0);
        $data['allocation_familiale'] = $data['nb_enfants'] * Agent::ALLOCATION_FAMILIALE_PAR_ENFANT;
        $data['exploitation_reseau'] = (float) ($data['exploitation_reseau'] ?? 0);

        return $data;
    }
}


