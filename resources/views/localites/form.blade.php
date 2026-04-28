@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $localite->exists ? 'Modifier la localite' : 'Nouvelle localite' }}
            </h1>

            <form method="POST"
                action="{{ $localite->exists ? route('localites.update', $localite) : route('localites.store') }}"
                class="space-y-6">
                @csrf
                @if ($localite->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="region" class="gesper-label">Region</label>
                    <input type="text" name="region" id="region" value="{{ old('region', $localite->region) }}"
                        class="gesper-input">
                    @error('region')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="provinces" class="gesper-label">Province</label>
                    <input type="text" name="provinces" id="provinces"
                        value="{{ old('provinces', $localite->provinces) }}" class="gesper-input">
                    @error('provinces')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="libelle" class="gesper-label">Localite</label>
                    <input type="text" name="libelle" id="libelle" value="{{ old('libelle', $localite->libelle) }}"
                        class="gesper-input">
                    @error('libelle')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="zone_id" class="gesper-label">Zone</label>
                    <select name="zone_id" id="zone_id" class="gesper-select">
                        <option value="">Selectionner une zone</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}"
                                {{ old('zone_id', $localite->zone_id) == $zone->id ? 'selected' : '' }}>
                                {{ $zone->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('zone_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="gesper-label">Code</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $localite->code) }}"
                        class="gesper-input">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $localite->exists ? $localite->actif : true) ? 'checked' : '' }}>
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
