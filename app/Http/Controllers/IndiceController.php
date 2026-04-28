<?php

namespace App\Http\Controllers;

use App\Exports\IndicesExport;
use App\Imports\IndicesImport;
use App\Models\Echelon;
use App\Models\Indice;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class IndiceController extends Controller
{
    public function index()
    {
        $items = Indice::with('echelon.classe.echelle.categorie')
            ->orderByDesc('id')
            ->get();

        return view('indices.index', compact('items'));
    }

    public function create()
    {
        return view('indices.form', $this->formData([
            'title' => 'Nouvel indice',
            'indice' => new Indice(),
        ]));
    }

    public function store(Request $request)
    {
        Indice::create($this->validatedData($request));

        return redirect()
            ->route('indices.index')
            ->with('success', 'Indice cree avec succes.');
    }

    public function edit(Indice $indice)
    {
        return view('indices.form', $this->formData([
            'title' => 'Modifier indice',
            'indice' => $indice,
        ]));
    }

    public function update(Request $request, Indice $indice)
    {
        $indice->update($this->validatedData($request, $indice));

        return redirect()
            ->route('indices.index')
            ->with('success', 'Indice modifie avec succes.');
    }

    public function destroy(Indice $indice)
    {
        $indice->delete();

        return redirect()
            ->route('indices.index')
            ->with('success', 'Indice supprime.');
    }

    public function export()
    {
        return Excel::download(new IndicesExport(), 'indices.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new IndicesImport(), $request->file('file'));

        return redirect()
            ->route('indices.index')
            ->with('success', 'Import reussi.');
    }

    private function formData(array $data): array
    {
        return $data + [
            'echelons' => Echelon::with('classe.echelle.categorie')
                ->get()
                ->sortBy(function (Echelon $echelon) {
                    return implode('|', [
                        optional(optional(optional($echelon->classe)->echelle)->categorie)->code ?? '',
                        optional(optional($echelon->classe)->echelle)->code ?? '',
                        optional($echelon->classe)->code ?? '',
                        $echelon->code ?? '',
                    ]);
                }),
        ];
    }

    private function validatedData(Request $request, ?Indice $indice = null): array
    {
        $data = $request->validate([
            'echelon_id' => 'required|exists:echelons,id|unique:indices,echelon_id,' . $indice?->id,
            'indice' => 'required|integer|min:1',
        ]);

        ['solde' => $solde, 'ir' => $ir, 'carfo' => $carfo] = $this->calculateAmounts((int) $data['indice']);

        $data['solde_indiciaire'] = $solde;
        $data['ir'] = $ir;
        $data['carfo'] = $carfo;

        return $data;
    }

    private function calculateAmounts(int $indice): array
    {
        $solde = (float) ceil(($indice * 2331) / 12);
        $ir = round($solde * 0.10, 2);
        $carfo = round($solde * 0.135, 2);

        return [
            'solde' => $solde,
            'ir' => $ir,
            'carfo' => $carfo,
        ];
    }
}
