@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Statistiques budgetaires</h1>
            <p class="text-sm text-slate-500">
                Totaux annuels et provisions calculees a partir de la base salaire.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-slate-900">Totaux</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2"><span>Effectif</span><strong>{{ $totals['effectif'] }}</strong></div>
                    <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2"><span>Total mensuel</span><strong>{{ number_format($totals['total_mensuel'], 0, ',', ' ') }}</strong></div>
                    <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2"><span>Incidence annuelle</span><strong>{{ number_format($totals['incidence_annuelle'], 0, ',', ' ') }}</strong></div>
                    <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2"><span>Technicite annuelle</span><strong>{{ number_format($totals['technicite'] * 12, 0, ',', ' ') }}</strong></div>
                    <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2"><span>Allocation familiale annuelle</span><strong>{{ number_format($totals['allocation_familiale'] * 12, 0, ',', ' ') }}</strong></div>
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-slate-900">Provisions</h2>
                <div class="grid gap-2 text-sm md:grid-cols-2">
                    @foreach ($provisions as $key => $value)
                        <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2">
                            <span>{{ strtoupper($key) }}</span>
                            <strong>{{ number_format($value, 0, ',', ' ') }}</strong>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
