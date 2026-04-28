@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">{{ $title }}</h1>
            <p class="text-sm text-slate-500">
                Les sorties sont determinees par la position administrative et la date de retraite.
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Matricule</th>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Prenoms</th>
                            <th class="px-4 py-3">Emploi</th>
                            <th class="px-4 py-3">Position</th>
                            <th class="px-4 py-3">Niveau</th>
                            <th class="px-4 py-3">Localite</th>
                            <th class="px-4 py-3">Date retraite</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($agents as $agent)
                            <tr>
                                <td class="px-4 py-3">{{ $agent->matricule }}</td>
                                <td class="px-4 py-3">{{ $agent->nom }}</td>
                                <td class="px-4 py-3">{{ $agent->prenoms }}</td>
                                <td class="px-4 py-3">{{ optional($agent->emploi)->libelle ?? '-' }}</td>
                                <td class="px-4 py-3">{{ optional($agent->position)->libelle ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $agent->resolved_niveau_libelle ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $agent->resolved_localite_libelle ?? '-' }}</td>
                                <td class="px-4 py-3">{{ optional($agent->date_retraite)->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                    {{ $emptyMessage }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
