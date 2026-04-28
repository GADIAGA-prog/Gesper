@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $specifiqueHarmonise->exists ? 'Modifier le spécifique harmonisé' : 'Nouveau spécifique harmonisé' }}
            </h1>

            <form method="POST"
                action="{{ $specifiqueHarmonise->exists ? route('specifiques_harmonises.update', $specifiqueHarmonise) : route('specifiques_harmonises.store') }}"
                class="space-y-6">
                @csrf
                @if ($specifiqueHarmonise->exists)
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
                                {{ old('emploi_code', $specifiqueHarmonise->emploi_code) == $emploi->code ? 'selected' : '' }}>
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
                                {{ old('zone_code', $specifiqueHarmonise->zone_code) == $zone->code ? 'selected' : '' }}>
                                {{ $zone->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('zone_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="montant_specifique_harmonise" class="gesper-label">Montant spécifique harmonisé</label>
                    <input type="number" step="0.01" min="0" name="montant_specifique_harmonise"
                        id="montant_specifique_harmonise"
                        value="{{ old('montant_specifique_harmonise', $specifiqueHarmonise->montant_specifique_harmonise) }}"
                        class="gesper-input">
                    @error('montant_specifique_harmonise')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $specifiqueHarmonise->exists ? $specifiqueHarmonise->actif : true) ? 'checked' : '' }}>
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
