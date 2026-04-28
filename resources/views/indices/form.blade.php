@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6 px-4 py-6 sm:px-6">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 px-6 py-6 text-white">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-300">Parametrage</p>
                <h1 class="mt-2 text-3xl font-semibold">{{ $title }}</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-300">
                    Selectionnez l'echelon, saisissez l'indice et les montants sont calcules automatiquement.
                </p>
            </div>

            <div class="p-6 sm:p-8">
                @if ($errors->any())
                    <div class="gesper-alert-error">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                    action="{{ $indice->exists ? route('indices.update', $indice) : route('indices.store') }}"
                    class="space-y-8">
                    @csrf
                    @if ($indice->exists)
                        @method('PUT')
                    @endif

                    <div class="grid gap-6 xl:grid-cols-[1.2fr,0.8fr]">
                        <section class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <div class="mb-5">
                                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-500">Selection</p>
                                <h2 class="mt-1 text-lg font-semibold text-slate-900">Donnees principales</h2>
                            </div>

                            <div class="grid gap-5">
                                <div>
                                    <label class="gesper-label" for="echelon_id">Echelon</label>
                                    <select id="echelon_id" name="echelon_id" class="gesper-select" required>
                                        <option value="">Choisir un echelon</option>
                                        @foreach ($echelons as $e)
                                            <option value="{{ $e->id }}"
                                                {{ old('echelon_id', $indice->echelon_id) == $e->id ? 'selected' : '' }}>
                                                {{ optional(optional(optional($e->classe)->echelle)->categorie)->code ?? '-' }}
                                                /
                                                {{ optional(optional($e->classe)->echelle)->code ?? '-' }}
                                                /
                                                {{ optional($e->classe)->code ?? '-' }}
                                                /
                                                {{ $e->code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="gesper-label" for="indice">Indice</label>
                                    <input type="number" min="1" step="1" name="indice" id="indice"
                                        value="{{ old('indice', $indice->indice) }}" class="gesper-input" required>
                                </div>
                            </div>
                        </section>

                        <section class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                            <div class="mb-5">
                                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-emerald-700">Calcul</p>
                                <h2 class="mt-1 text-lg font-semibold text-slate-900">Montants generes</h2>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="gesper-label" for="solde">Solde indiciaire</label>
                                    <input type="text" id="solde"
                                        value="{{ old('solde_indiciaire', $indice->solde_indiciaire ? number_format($indice->solde_indiciaire, 0, ',', ' ') : '') }}"
                                        class="gesper-input bg-white/80 text-slate-600" readonly>
                                </div>

                                <div>
                                    <label class="gesper-label" for="ir">IR</label>
                                    <input type="text" id="ir"
                                        value="{{ old('ir', $indice->ir ? number_format($indice->ir, 0, ',', ' ') : '') }}"
                                        class="gesper-input bg-white/80 text-slate-600" readonly>
                                </div>

                                <div>
                                    <label class="gesper-label" for="carfo">CARFO</label>
                                    <input type="text" id="carfo"
                                        value="{{ old('carfo', $indice->carfo ? number_format($indice->carfo, 0, ',', ' ') : '') }}"
                                        class="gesper-input bg-white/80 text-slate-600" readonly>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-6">
                        <button type="submit" class="gesper-btn-save">Enregistrer</button>
                        <a href="{{ route('indices.index') }}"
                            class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                            Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const indiceInput = document.getElementById('indice');
        const soldeInput = document.getElementById('solde');
        const irInput = document.getElementById('ir');
        const carfoInput = document.getElementById('carfo');

        const formatter = new Intl.NumberFormat('fr-FR', {
            maximumFractionDigits: 0
        });

        function calculer() {
            const indice = parseFloat(indiceInput.value);

            if (!indice || indice <= 0) {
                soldeInput.value = '';
                irInput.value = '';
                carfoInput.value = '';
                return;
            }

            const solde = Math.ceil((indice * 2331) / 12);
            const ir = solde * 0.10;
            const carfo = solde * 0.135;

            soldeInput.value = formatter.format(solde);
            irInput.value = formatter.format(ir);
            carfoInput.value = formatter.format(carfo);
        }

        indiceInput.addEventListener('input', calculer);
        calculer();
    </script>
@endsection
