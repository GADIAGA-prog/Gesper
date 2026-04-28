<?php

namespace App\Http\Controllers;

use App\Exports\EchellesExport;
use App\Imports\EchellesImport;
use App\Models\Agent;
use App\Models\Categorie;
use App\Models\Echelle;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EchelleController extends Controller
{
    public function index(Request $request)
    {
        $direction = $request->get('direction', 'asc');

        $items = Echelle::with('categorie')
            ->orderByRaw("CAST(code AS UNSIGNED) $direction")
            ->orderBy('code', $direction)
            ->get();

        return view('echelles.index', [
            'items' => $items,
            'direction' => $direction,
        ]);
    }

    public function create()
    {
        return view('echelles.form', [
            'item' => new Echelle(),
            'categories' => Categorie::orderBy('code')->get(),
            'title' => 'Nouvelle echelle',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'categorie_id' => 'required|exists:categories,id',
            'code' => 'required|string|max:50|unique:echelles,code',
            'libelle' => 'required|string|max:255',
            'age_depart_retraite' => 'nullable|integer|min:1|max:100',
        ]);

        $echelle = Echelle::create($data);
        $this->syncAgentRetirementDates($echelle);

        return redirect()->route('echelles.index')->with('success', 'Echelle creee.');
    }

    public function edit(Echelle $echelle)
    {
        return view('echelles.form', [
            'item' => $echelle,
            'categories' => Categorie::orderBy('code')->get(),
            'title' => 'Modifier echelle',
        ]);
    }

    public function update(Request $request, Echelle $echelle)
    {
        $data = $request->validate([
            'categorie_id' => 'required|exists:categories,id',
            'code' => 'required|string|max:50|unique:echelles,code,' . $echelle->id,
            'libelle' => 'required|string|max:255',
            'age_depart_retraite' => 'nullable|integer|min:1|max:100',
        ]);

        $echelle->update($data);
        $this->syncAgentRetirementDates($echelle->fresh());

        return redirect()->route('echelles.index')->with('success', 'Echelle modifiee.');
    }

    public function destroy(Echelle $echelle)
    {
        $echelle->delete();

        return back()->with('success', 'Echelle supprimee.');
    }

    public function export()
    {
        return Excel::download(new EchellesExport, 'echelles.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new EchellesImport, $request->file('file'));

        Echelle::query()
            ->orderBy('id')
            ->get()
            ->each(fn (Echelle $echelle) => $this->syncAgentRetirementDates($echelle));

        return redirect()->route('echelles.index')
            ->with('success', 'Import reussi');
    }

    private function syncAgentRetirementDates(Echelle $echelle): void
    {
        Agent::query()
            ->whereHas('indice.echelon.classe', function ($query) use ($echelle) {
                $query->where('echelle_id', $echelle->id);
            })
            ->with('indice.echelon.classe.echelle')
            ->chunkById(100, function ($agents) {
                foreach ($agents as $agent) {
                    $agent->forceFill([
                        'date_retraite' => $agent->calculateDateRetraite(),
                    ])->saveQuietly();
                }
            });
    }
}
