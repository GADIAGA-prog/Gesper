@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $positionAdministrative->exists ? 'Modifier la position administrative' : 'Nouvelle position administrative' }}
            </h1>

            <form method="POST"
                action="{{ $positionAdministrative->exists ? route('positions-administratives.update', $positionAdministrative) : route('positions-administratives.store') }}"
                class="space-y-6">
                @csrf
                @if ($positionAdministrative->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="code" class="gesper-label">Code</label>
                    <input type="text" name="code" id="code"
                        value="{{ old('code', $positionAdministrative->code) }}" class="gesper-input">
                </div>

                <div>
                    <label for="libelle" class="gesper-label">Libelle</label>
                    <input type="text" name="libelle" id="libelle"
                        value="{{ old('libelle', $positionAdministrative->libelle) }}" class="gesper-input">
                </div>

                <div>
                    <label for="nature" class="gesper-label">Nature</label>
                    <select name="nature" id="nature" class="gesper-select">
                        <option value="">Selectionner une nature</option>
                        <option value="en_activite"
                            {{ old('nature', $positionAdministrative->nature) === 'en_activite' ? 'selected' : '' }}>
                            Activite
                        </option>
                        <option value="sortie_temporaire"
                            {{ old('nature', $positionAdministrative->nature) === 'sortie_temporaire' ? 'selected' : '' }}>
                            Sortie temporaire
                        </option>
                        <option value="sortie_definitive"
                            {{ old('nature', $positionAdministrative->nature) === 'sortie_definitive' ? 'selected' : '' }}>
                            Sortie definitive
                        </option>
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $positionAdministrative->exists ? $positionAdministrative->actif : true) ? 'checked' : '' }}>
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
@endsection
