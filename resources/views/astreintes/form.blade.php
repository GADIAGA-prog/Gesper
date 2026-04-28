@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $astreinte->exists ? 'Modifier l’astreinte' : 'Nouvelle astreinte' }}
            </h1>

            <form method="POST"
                action="{{ $astreinte->exists ? route('astreintes.update', $astreinte) : route('astreintes.store') }}"
                class="space-y-6">
                @csrf
                @if ($astreinte->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="emploi_code" class="gesper-label">Emploi</label>
                    <select name="emploi_code" id="emploi_code" class="gesper-select">
                        <option value="">Sélectionner un emploi</option>
                        @foreach ($emplois as $emploi)
                            <option value="{{ $emploi->code }}"
                                {{ old('emploi_code', $astreinte->emploi_code) == $emploi->code ? 'selected' : '' }}>
                                {{ $emploi->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('emploi_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="zone_code" class="gesper-label">Zone</label>
                    <select name="zone_code" id="zone_code" class="gesper-select">
                        <option value="">Sélectionner une zone</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->code }}"
                                {{ old('zone_code', $astreinte->zone_code) == $zone->code ? 'selected' : '' }}>
                                {{ $zone->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('zone_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="montant_astreinte" class="gesper-label">Montant astreinte</label>
                    <input type="number" step="0.01" min="0" name="montant_astreinte" id="montant_astreinte"
                        value="{{ old('montant_astreinte', $astreinte->montant_astreinte) }}" class="gesper-input">
                    @error('montant_astreinte')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $astreinte->exists ? $astreinte->actif : true) ? 'checked' : '' }}>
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
