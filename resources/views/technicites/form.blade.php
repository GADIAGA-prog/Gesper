@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $technicite->exists ? 'Modifier la technicité' : 'Nouvelle technicité' }}
            </h1>

            <form method="POST"
                action="{{ $technicite->exists ? route('technicites.update', $technicite) : route('technicites.store') }}"
                class="space-y-6">
                @csrf
                @if ($technicite->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="echelle_code" class="gesper-label">Échelle</label>
                    <select name="echelle_code" id="echelle_code" class="gesper-select">
                        <option value="">Sélectionner un code echelle</option>
                        @foreach ($echelles as $echelle)
                            <option value="{{ $echelle->code }}"
                                {{ old('echelle_code', $technicite->echelle_code) == $echelle->code ? 'selected' : '' }}>
                                {{ $echelle->code }}
                            </option>
                        @endforeach
                    </select>
                    @error('echelle_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="montant_technicite" class="gesper-label">Montant</label>
                    <input type="number" step="0.01" min="0" name="montant_technicite" id="montant_technicite"
                        value="{{ old('montant_technicite', $technicite->montant_technicite) }}" class="gesper-input">
                    @error('montant_technicite')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $technicite->exists ? $technicite->actif : true) ? 'checked' : '' }}>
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
