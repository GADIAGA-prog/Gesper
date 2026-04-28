@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Tableau II-1</h1>
                <p class="text-sm text-slate-500">Depenses de personnel consolidees par categorisation.</p>
            </div>

            <a href="{{ route('tableau-ii.export') }}" class="gesper-btn-export">
                Export Excel
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Categorie</th>
                            <th class="px-4 py-3">Echelle</th>
                            <th class="px-4 py-3">Classe</th>
                            <th class="px-4 py-3">Echelon</th>
                            <th class="px-4 py-3">Indice</th>
                            <th class="px-4 py-3">Effectif</th>
                            <th class="px-4 py-3">Solde</th>
                            <th class="px-4 py-3">IR</th>
                            <th class="px-4 py-3">CARFO</th>
                            <th class="px-4 py-3">Exploit</th>
                            <th class="px-4 py-3">Total brut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($data as $row)
                            <tr>
                                <td class="px-4 py-3">{{ $row->categorie }}</td>
                                <td class="px-4 py-3">{{ $row->echelle }}</td>
                                <td class="px-4 py-3">{{ $row->classe }}</td>
                                <td class="px-4 py-3">{{ $row->echelon }}</td>
                                <td class="px-4 py-3">{{ $row->indice }}</td>
                                <td class="px-4 py-3">{{ $row->effectif }}</td>
                                <td class="px-4 py-3">{{ number_format($row->total_solde, 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row->total_ir, 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row->total_carfo, 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row->total_exploitation, 0, ',', ' ') }}</td>
                                <td class="px-4 py-3 font-semibold">
                                    {{ number_format($row->total_solde + $row->total_ir + $row->total_exploitation, 0, ',', ' ') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-4 py-8 text-center text-slate-500">
                                    Aucune donnee disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-100 font-semibold text-slate-800">
                        <tr>
                            <td class="px-4 py-3" colspan="5">Total general</td>
                            <td class="px-4 py-3">{{ $totaux['effectif'] }}</td>
                            <td class="px-4 py-3">{{ number_format($totaux['solde'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">{{ number_format($totaux['ir'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">{{ number_format($totaux['carfo'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">{{ number_format($totaux['exploitation'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">
                                {{ number_format($totaux['solde'] + $totaux['ir'] + $totaux['exploitation'], 0, ',', ' ') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
