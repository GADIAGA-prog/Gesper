@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $niveau4->exists ? 'Modifier le niveau 4' : 'Nouveau niveau 4' }}
            </h1>

            <form method="POST" action="{{ $niveau4->exists ? route('niveau4.update', $niveau4) : route('niveau4.store') }}"
                class="space-y-6">
                @csrf
                @if ($niveau4->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="niveau3_id" class="gesper-label">Niveau 3</label>
                    <select name="niveau3_id" id="niveau3_id" class="gesper-select">
                        <option value="">Selectionner un niveau 3</option>
                        @foreach ($niveaux3 as $niveau3)
                            <option value="{{ $niveau3->id }}" data-code="{{ $niveau3->code }}"
                                {{ old('niveau3_id', $niveau4->niveau3_id) == $niveau3->id ? 'selected' : '' }}>
                                {{ $niveau3->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('niveau3_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="action_id" class="gesper-label">Action</label>
                    <select name="action_id" id="action_id" class="gesper-select">
                        <option value="">Selectionner une action</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action->id }}"
                                {{ old('action_id', $niveau4->action_id) == $action->id ? 'selected' : '' }}>
                                {{ $action->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('action_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="localite_id" class="gesper-label">Localite</label>
                    <select name="localite_id" id="localite_id" class="gesper-select">
                        <option value="">Selectionner une localite</option>
                        @foreach ($localites as $localite)
                            <option value="{{ $localite->id }}"
                                {{ old('localite_id', $niveau4->localite_id) == $localite->id ? 'selected' : '' }}>
                                {{ $localite->libelle }}
                            </option>
                        @endforeach
                    </select>
                    <p id="localite_help" class="mt-1 text-sm text-slate-500">
                        Si vous laissez vide, le niveau 4 heritera de la localite du niveau 3.
                    </p>
                    @error('localite_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="gesper-label">Code</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $niveau4->code) }}"
                        class="gesper-input">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="libelle" class="gesper-label">Libelle</label>
                    <input type="text" name="libelle" id="libelle" value="{{ old('libelle', $niveau4->libelle) }}"
                        class="gesper-input">
                    @error('libelle')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $niveau4->exists ? $niveau4->actif : true) ? 'checked' : '' }}>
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
            const niveau3Select = document.getElementById('niveau3_id');
            const localiteSelect = document.getElementById('localite_id');
            const help = document.getElementById('localite_help');

            const syncLocaliteRule = () => {
                const selectedOption = niveau3Select?.selectedOptions?.[0];
                const code = (selectedOption?.dataset.code || '').trim().toUpperCase();
                const forceOuaga = code !== '' && !code.startsWith('BF');

                if (!localiteSelect || !help) {
                    return;
                }

                localiteSelect.disabled = forceOuaga;
                help.textContent = forceOuaga
                    ? 'La localite du niveau 4 sera automatiquement Ouagadougou.'
                    : 'Si vous laissez vide, le niveau 4 heritera de la localite du niveau 3.';
            };

            niveau3Select?.addEventListener('change', syncLocaliteRule);
            syncLocaliteRule();
        });
    </script>
@endsection
