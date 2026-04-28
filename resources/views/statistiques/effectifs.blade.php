@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Statistiques des effectifs</h1>
            <p class="text-sm text-slate-500">Synthese simple par sexe, nature de position et niveau 4.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-slate-900">Par sexe</h2>
                <div class="space-y-2 text-sm">
                    @foreach ($statsBySexe as $row)
                        <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                            <span>{{ $row->sexe }}</span>
                            <strong>{{ $row->total }}</strong>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-slate-900">Par nature</h2>
                <div class="space-y-2 text-sm">
                    @foreach ($statsByNature as $row)
                        <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                            <span>{{ $row->nature }}</span>
                            <strong>{{ $row->total }}</strong>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-slate-900">Par niveau 4</h2>
                <div class="space-y-2 text-sm">
                    @foreach ($statsByNiveau4 as $row)
                        <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                            <span>{{ $row->niveau4 }}</span>
                            <strong>{{ $row->total }}</strong>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
