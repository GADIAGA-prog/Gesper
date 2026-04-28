@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $niveau3->exists ? 'Modifier le niveau 3' : 'Nouveau niveau 3' }}
            </h1>

            <form method="POST" action="{{ $niveau3->exists ? route('niveau3.update', $niveau3) : route('niveau3.store') }}"
                class="space-y-6">
                @csrf
                @if ($niveau3->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="niveau2_id" class="gesper-label">Niveau 2</label>
                    <select name="niveau2_id" id="niveau2_id" class="gesper-select">
                        <option value="">Selectionner un niveau 2</option>
                        @foreach ($niveaux2 as $niveau2)
                            <option value="{{ $niveau2->id }}"
                                {{ old('niveau2_id', $niveau3->niveau2_id) == $niveau2->id ? 'selected' : '' }}>
                                {{ $niveau2->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('niveau2_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="gesper-label">Code</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $niveau3->code) }}"
                        class="gesper-input">
                    <p id="localite_rule_message" class="mt-1 text-sm text-slate-500">
                        Si le code ne commence pas par BF, la localite sera automatiquement Ouagadougou.
                    </p>
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="libelle" class="gesper-label">Libelle</label>
                    <input type="text" name="libelle" id="libelle" value="{{ old('libelle', $niveau3->libelle) }}"
                        class="gesper-input">
                    @error('libelle')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="localite_id" class="gesper-label">Localite</label>
                    <select name="localite_id" id="localite_id" class="gesper-select">
                        <option value="">Selectionner une localite</option>
                        @foreach ($localites as $localite)
                            <option value="{{ $localite->id }}"
                                {{ old('localite_id', $niveau3->localite_id) == $localite->id ? 'selected' : '' }}>
                                {{ $localite->libelle }}
                            </option>
                        @endforeach
                    </select>
                    <p id="localite_help" class="mt-1 text-sm text-slate-500">
                        Pour un code BF, vous pouvez choisir la localite associee au niveau 3.
                    </p>
                    @error('localite_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $niveau3->exists ? $niveau3->actif : true) ? 'checked' : '' }}>
                    <label for="actif" class="text-sm font-medium text-gray-900">
                        Actif
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="gesper-btn-save">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const codeInput = document.getElementById('code');
            const localiteSelect = document.getElementById('localite_id');
            const help = document.getElementById('localite_help');

            const syncLocaliteRule = () => {
                const code = (codeInput?.value || '').trim().toUpperCase();
                const forceOuaga = code !== '' && !code.startsWith('BF');

                if (!localiteSelect || !help) {
                    return;
                }

                localiteSelect.disabled = forceOuaga;
                help.textContent = forceOuaga
                    ? 'Ce niveau 3 sera automatiquement rattache a Ouagadougou.'
                    : 'Pour un code BF, vous pouvez choisir la localite associee au niveau 3.';
            };

            codeInput?.addEventListener('input', syncLocaliteRule);
            syncLocaliteRule();
        });
    </script>
@endsection
