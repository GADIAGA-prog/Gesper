@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Base salaire</h1>
            <p class="text-sm text-slate-500">
                Vue budgetaire mensuelle des agents a partir des parametres disponibles.
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Matricule</th>
                            <th class="px-4 py-3">Nom complet</th>
                            <th class="px-4 py-3">Niveau 4</th>
                            <th class="px-4 py-3">Indice</th>
                            <th class="px-4 py-3">SI</th>
                            <th class="px-4 py-3">IR</th>
                            <th class="px-4 py-3">Resp.</th>
                            <th class="px-4 py-3">Astreinte</th>
                            <th class="px-4 py-3">Logement</th>
                            <th class="px-4 py-3">Technicite</th>
                            <th class="px-4 py-3">Autres</th>
                            <th class="px-4 py-3">AF</th>
                            <th class="px-4 py-3">CARFO</th>
                            <th class="px-4 py-3">Mensuel</th>
                            <th class="px-4 py-3">Annuel</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rows as $row)
                            <tr>
                                <td class="px-4 py-3">{{ $row['matricule'] }}</td>
                                <td class="px-4 py-3">{{ $row['nom_complet'] }}</td>
                                <td class="px-4 py-3">{{ $row['niveau4'] ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $row['indice'] ?? '-' }}</td>
                                <td class="px-4 py-3">{{ number_format($row['solde_indiciaire'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row['ir'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row['indemnite_responsabilite'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row['astreinte'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row['logement'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row['technicite'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row['autres'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row['allocation_familiale'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($row['carfo'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3 font-semibold">{{ number_format($row['total_mensuel'], 0, ',', ' ') }}</td>
                                <td class="px-4 py-3 font-semibold">{{ number_format($row['incidence_annuelle'], 0, ',', ' ') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="px-4 py-8 text-center text-slate-500">
                                    Aucune donnee budgetaire disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-100 font-semibold text-slate-800">
                        <tr>
                            <td class="px-4 py-3" colspan="13">Total</td>
                            <td class="px-4 py-3">{{ number_format($totals['total_mensuel'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">{{ number_format($totals['incidence_annuelle'], 0, ',', ' ') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
