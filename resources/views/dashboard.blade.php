@extends('layouts.app')

@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d ensemble des effectifs, de la structure et des indicateurs budgetaires')

@section('content')
    @php
        $maxSexe = max(1, (int) $distributionBySexe->max('total'));
        $maxNature = max(1, (int) $distributionByNature->max('total'));
        $maxNiveau4 = max(1, (int) $distributionByNiveau4->max('total'));
    @endphp

    <div class="space-y-8">
        <section
            class="overflow-hidden rounded-[32px] border border-slate-200 bg-[radial-gradient(circle_at_top_left,_rgba(59,130,246,0.16),_transparent_22rem),linear-gradient(135deg,_#0f172a_0%,_#111827_42%,_#1e293b_100%)] px-8 py-9 text-white shadow-xl shadow-slate-900/10">
            <div class="grid gap-8 lg:grid-cols-[1.4fr_0.9fr] lg:items-end">
                <div class="space-y-4">
                    <span
                        class="inline-flex items-center rounded-full border border-white/10 bg-white/8 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-slate-200">
                        Synthese executive
                    </span>
                    <div class="space-y-3">
                        <h1 class="max-w-3xl text-4xl font-black tracking-tight">Tableau de bord GESPER</h1>
                        <p class="max-w-2xl text-sm leading-6 text-slate-300">
                            Suivi rapide des effectifs, de la configuration administrative et de l'incidence budgetaire
                            à partir des données déjà saisies dans l'application.
                        </p>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                        <div class="text-xs uppercase tracking-[0.2em] text-slate-300">Effectif</div>
                        <div class="mt-3 text-3xl font-black">{{ number_format($stats['agents'], 0, ',', ' ') }}</div>
                        <div class="mt-2 text-sm text-slate-300">Agents suivis dans la base definitive</div>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                        <div class="text-xs uppercase tracking-[0.2em] text-slate-300">Mensuel</div>
                        <div class="mt-3 text-3xl font-black">
                            {{ number_format($budgetTotals['total_mensuel'], 0, ',', ' ') }}</div>
                        <div class="mt-2 text-sm text-slate-300">Masse budgetaire mensuelle estimée</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="gesper-card p-5">
                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Utilisateurs</div>
                <div class="mt-3 text-3xl font-black text-slate-900">{{ number_format($stats['users'], 0, ',', ' ') }}</div>
                <p class="mt-2 text-sm text-slate-500">Comptes actifs pour gerer la plateforme.</p>
            </article>

            <article class="gesper-card p-5">
                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Sorties temporaires</div>
                <div class="mt-3 text-3xl font-black text-amber-600">
                    {{ number_format($stats['sorties_temporaires'], 0, ',', ' ') }}</div>
                <p class="mt-2 text-sm text-slate-500">Agents actuellement en sortie temporaire.</p>
            </article>

            <article class="gesper-card p-5">
                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Sorties definitives</div>
                <div class="mt-3 text-3xl font-black text-rose-600">
                    {{ number_format($stats['sorties_definitives'], 0, ',', ' ') }}</div>
                <p class="mt-2 text-sm text-slate-500">Radiations et departs deja effectifs.</p>
            </article>

            <article class="gesper-card p-5">
                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Moyenne mensuelle</div>
                <div class="mt-3 text-3xl font-black text-emerald-600">{{ number_format($averageMonthly, 0, ',', ' ') }}
                </div>
                <p class="mt-2 text-sm text-slate-500">Charge moyenne par agent sur le mois.</p>
            </article>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
            <div class="space-y-6">
                <div class="gesper-card p-6">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Indicateurs de pilotage</h2>
                            <p class="text-sm text-slate-500">Vue synthetique de la volumetrie et du budget.</p>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <div class="gesper-card-muted p-4">
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Programmes</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">
                                {{ number_format($stats['programmes'], 0, ',', ' ') }}</div>
                        </div>
                        <div class="gesper-card-muted p-4">
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Actions</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">
                                {{ number_format($stats['actions'], 0, ',', ' ') }}</div>
                        </div>
                        <div class="gesper-card-muted p-4">
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Localites</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">
                                {{ number_format($stats['localites'], 0, ',', ' ') }}</div>
                        </div>
                        <div class="gesper-card-muted p-4">
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Structures</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">
                                {{ number_format($stats['structures'], 0, ',', ' ') }}</div>
                        </div>
                        <div class="gesper-card-muted p-4">
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Incidence annuelle</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">
                                {{ number_format($budgetTotals['incidence_annuelle'], 0, ',', ' ') }}</div>
                        </div>
                        <div class="gesper-card-muted p-4">
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Allocation familiale</div>
                            <div class="mt-2 text-2xl font-bold text-slate-900">
                                {{ number_format($budgetTotals['allocation_familiale'], 0, ',', ' ') }}</div>
                        </div>
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-3">
                    <section class="gesper-card p-6">
                        <h2 class="text-lg font-bold text-slate-900">Par sexe</h2>
                        <div class="mt-5 space-y-4">
                            @forelse ($distributionBySexe as $item)
                                <div>
                                    <div class="mb-2 flex items-center justify-between text-sm">
                                        <span class="font-medium text-slate-700">{{ $item->label }}</span>
                                        <span class="text-slate-500">{{ $item->total }}</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full bg-blue-600"
                                            style="width: {{ ($item->total / $maxSexe) * 100 }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">Aucune donnée disponible.</p>
                            @endforelse
                        </div>
                    </section>

                    <section class="gesper-card p-6">
                        <h2 class="text-lg font-bold text-slate-900">Par nature</h2>
                        <div class="mt-5 space-y-4">
                            @forelse ($distributionByNature as $item)
                                <div>
                                    <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                                        <span
                                            class="font-medium text-slate-700">{{ str_replace('_', ' ', $item->label) }}</span>
                                        <span class="text-slate-500">{{ $item->total }}</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full bg-emerald-500"
                                            style="width: {{ ($item->total / $maxNature) * 100 }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">Aucune donnée disponible.</p>
                            @endforelse
                        </div>
                    </section>

                    <section class="gesper-card p-6">
                        <h2 class="text-lg font-bold text-slate-900">Top niveau 4</h2>
                        <div class="mt-5 space-y-4">
                            @forelse ($distributionByNiveau4 as $item)
                                <div>
                                    <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                                        <span class="font-medium text-slate-700">{{ $item->label }}</span>
                                        <span class="text-slate-500">{{ $item->total }}</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full bg-indigo-500"
                                            style="width: {{ ($item->total / $maxNiveau4) * 100 }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">Aucune donnée disponible.</p>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>

            <div class="space-y-6">
                <section class="gesper-card p-6">
                    <h2 class="text-lg font-bold text-slate-900">Acces rapides</h2>
                    <div class="mt-5 grid gap-3">
                        @can('effectifs.access')
                            <a href="{{ route('base-definitive.index') }}"
                                class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                Base definitive
                            </a>
                        @endcan
                        @can('budget.access')
                            <a href="{{ route('base-salaire.index') }}"
                                class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                Base salaire
                            </a>
                            <a href="{{ route('statistiques.budget') }}"
                                class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                Statistiques budgetaires
                            </a>
                        @endcan
                        @can('parametrage.access')
                            <a href="{{ route('programmes.index') }}"
                                class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                Parametrage des programmes
                            </a>
                            <a href="{{ route('localites.index') }}"
                                class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                Parametrage des localites
                            </a>
                        @endcan
                        @canany(['users.manage', 'users.read'])
                            <a href="{{ route('users.index') }}"
                                class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                Gestion des utilisateurs
                            </a>
                        @endcanany
                    </div>
                </section>

                <section class="gesper-card p-6">
                    <h2 class="text-lg font-bold text-slate-900">Composition budgetaire</h2>
                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-slate-600">Solde indiciaire</span>
                            <strong
                                class="text-slate-900">{{ number_format($budgetTotals['solde_indiciaire'], 0, ',', ' ') }}</strong>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-slate-600">IR</span>
                            <strong class="text-slate-900">{{ number_format($budgetTotals['ir'], 0, ',', ' ') }}</strong>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-slate-600">Logement</span>
                            <strong
                                class="text-slate-900">{{ number_format($budgetTotals['logement'], 0, ',', ' ') }}</strong>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-slate-600">Technicite</span>
                            <strong
                                class="text-slate-900">{{ number_format($budgetTotals['technicite'], 0, ',', ' ') }}</strong>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span class="text-slate-600">CARFO</span>
                            <strong
                                class="text-slate-900">{{ number_format($budgetTotals['carfo'], 0, ',', ' ') }}</strong>
                        </div>
                    </div>
                </section>
            </div>
        </section>

        <section class="gesper-card p-6">
            <div class="mb-5 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Derniers agents enregistrés</h2>
                    <p class="text-sm text-slate-500">Apercu rapide des dernières creations dans la base.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-slate-200 text-left text-slate-500">
                        <tr>
                            <th class="px-3 py-3">Matricule</th>
                            <th class="px-3 py-3">Nom complet</th>
                            <th class="px-3 py-3">Emploi</th>
                            <th class="px-3 py-3">Niveau 4</th>
                            <th class="px-3 py-3">Localite</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentAgents as $agent)
                            <tr>
                                <td class="px-3 py-3 font-medium text-slate-900">{{ $agent->matricule }}</td>
                                <td class="px-3 py-3 text-slate-700">{{ trim($agent->nom . ' ' . $agent->prenoms) }}</td>
                                <td class="px-3 py-3 text-slate-600">{{ $agent->emploi?->libelle ?? '-' }}</td>
                                <td class="px-3 py-3 text-slate-600">{{ $agent->resolved_niveau_libelle ?? '-' }}</td>
                                <td class="px-3 py-3 text-slate-600">
                                    {{ $agent->resolved_localite_libelle ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-8 text-center text-slate-500">
                                    Aucun agent disponible pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
