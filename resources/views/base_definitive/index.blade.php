@extends('layouts.app')

@section('page-title', 'Base definitive des agents')
@section('page-subtitle', 'Consultation, recherche et gestion de la base principale')

@section('content')
    <div class="space-y-6" x-data="{ expanded: false }" x-effect="document.body.classList.toggle('overflow-hidden', expanded)">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Base definitive des agents</h1>
                <p class="text-sm text-slate-500">
                    Vue reduite conforme au cahier de charges, avec acces au detail de chaque agent.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('agents.create') }}" class="gesper-btn-add">
                    + Nouvel agent
                </a>

                <form action="{{ route('agents.export') }}" method="GET">
                    <button type="submit" class="gesper-btn-export">Export Excel</button>
                </form>

                <button type="button" class="gesper-btn-secondary" @click="expanded = !expanded">
                    <span x-text="expanded ? 'Reduire la base' : 'Etendre la base principale'"></span>
                </button>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('base-definitive.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="md:col-span-8">
                    <input type="text" name="search" value="{{ $search ?? request('search') }}"
                        placeholder="Rechercher par matricule, nom ou prenoms" class="gesper-input">
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="gesper-btn-save w-full justify-center">Filtrer</button>
                </div>

                <div class="md:col-span-2">
                    <a href="{{ route('base-definitive.index') }}"
                        class="inline-flex w-full justify-center rounded-lg border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Reinitialiser
                    </a>
                </div>
            </form>
        </div>

        <div x-show="expanded" x-cloak class="fixed inset-0 z-40 bg-slate-950/35 backdrop-blur-sm"></div>

        <form method="POST" action="{{ route('agents.bulk_delete') }}" class="space-y-4"
            :class="expanded ? 'gesper-floating-panel-active' : ''">
            @csrf

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="text-sm text-slate-500" x-show="expanded" x-cloak>
                    Mode etendu actif. Utilisez ce panneau pour parcourir plus confortablement la base.
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" class="gesper-btn-secondary" x-show="expanded" x-cloak @click="expanded = false">
                        Fermer
                    </button>

                    <button type="submit" class="gesper-btn-delete"
                        onclick="return confirm('Confirmer la suppression des agents selectionnes ?')">
                        Supprimer la selection
                    </button>
                </div>
            </div>

            <div class="gesper-expand-table overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="gesper-expand-table-scroll overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-slate-600">
                            <tr>
                                <th class="px-4 py-3">
                                    <input type="checkbox" onclick="checkAll(this)">
                                </th>
                                <th class="px-4 py-3">Matricule</th>
                                <th class="px-4 py-3">Nom</th>
                                <th class="px-4 py-3">Prenoms</th>
                                <th class="px-4 py-3">Sexe</th>
                                <th class="px-4 py-3">Age</th>
                                <th class="px-4 py-3">Date retraite</th>
                                <th class="px-4 py-3">Emploi</th>
                                <th class="px-4 py-3">Categorie</th>
                                <th class="px-4 py-3">Echelle</th>
                                <th class="px-4 py-3">Classe</th>
                                <th class="px-4 py-3">Echelon</th>
                                <th class="px-4 py-3">Niveau 4</th>
                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($agents as $agent)
                                <tr class="align-top">
                                    <td class="px-4 py-3">
                                        <input type="checkbox" name="agent_ids[]" value="{{ $agent->id }}">
                                    </td>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $agent->matricule }}</td>
                                    <td class="px-4 py-3">{{ $agent->nom }}</td>
                                    <td class="px-4 py-3">{{ $agent->prenoms }}</td>
                                    <td class="px-4 py-3">{{ $agent->sexe }}</td>
                                    <td class="px-4 py-3">{{ $agent->age ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ optional($agent->date_retraite)->format('d/m/Y') ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ optional($agent->emploi)->libelle ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $agent->categorie_code ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $agent->echelle_code ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $agent->classe_code ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $agent->echelon_code ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $agent->resolved_niveau_libelle ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('agents.edit', $agent) }}" class="gesper-btn-edit">
                                                Modifier
                                            </a>

                                            <details class="rounded-md border border-slate-200 bg-slate-50 px-3 py-2">
                                                <summary class="cursor-pointer text-xs font-semibold uppercase text-slate-600">
                                                    Details
                                                </summary>

                                                <div class="mt-3 space-y-1 text-xs text-slate-700">
                                                    <div><span class="font-semibold">Programme :</span> {{ $agent->programme_libelle ?? '-' }}</div>
                                                    <div><span class="font-semibold">Action :</span> {{ $agent->action_libelle ?? '-' }}</div>
                                                    <div><span class="font-semibold">Position :</span> {{ optional($agent->position)->libelle ?? '-' }}</div>
                                                    <div><span class="font-semibold">Localite :</span> {{ $agent->resolved_localite_libelle ?? '-' }}</div>
                                                    <div><span class="font-semibold">Fonction :</span> {{ optional($agent->fonction)->libelle ?? '-' }}</div>
                                                    <div><span class="font-semibold">Contact :</span> {{ $agent->contact ?? '-' }}</div>
                                                    <div><span class="font-semibold">Date retraite :</span> {{ optional($agent->date_retraite)->format('d/m/Y') ?? '-' }}</div>
                                                </div>
                                            </details>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="px-4 py-8 text-center text-slate-500">
                                        Aucun agent trouve.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>

        <div>
            {{ $agents->links() }}
        </div>
    </div>

    <script>
        function checkAll(master) {
            document.querySelectorAll('input[name="agent_ids[]"]').forEach((checkbox) => {
                checkbox.checked = master.checked;
            });
        }
    </script>
@endsection
