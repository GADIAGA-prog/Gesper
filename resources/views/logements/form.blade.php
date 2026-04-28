@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $logement->exists ? 'Modifier le logement' : 'Nouveau logement' }}
            </h1>

            <form method="POST"
                action="{{ $logement->exists ? route('logements.update', $logement) : route('logements.store') }}"
                class="space-y-6">
                @csrf
                @if ($logement->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="categorie_id" class="gesper-label">Categorie</label>
                    <select name="categorie_id" id="categorie_id" class="gesper-select">
                        <option value="">Selectionner une categorie</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id }}"
                                {{ old('categorie_id', $logement->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="enseignant" class="gesper-label">Enseignant</label>
                    <select name="enseignant" id="enseignant" class="gesper-select">
                        <option value="1"
                            {{ (string) old('enseignant', $logement->exists ? (int) $logement->enseignant : 0) === '1' ? 'selected' : '' }}>
                            Oui
                        </option>
                        <option value="0"
                            {{ (string) old('enseignant', $logement->exists ? (int) $logement->enseignant : 0) === '0' ? 'selected' : '' }}>
                            Non
                        </option>
                    </select>
                    @error('enseignant')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="en-classe-select-wrapper">
                    <label for="en_classe" class="gesper-label">En classe</label>
                    <select name="en_classe" id="en_classe" class="gesper-select">
                        <option value="1"
                            {{ (string) old('en_classe', $logement->type_enseignant === 'classe' ? 1 : 0) === '1' ? 'selected' : '' }}>
                            Oui
                        </option>
                        <option value="0"
                            {{ (string) old('en_classe', $logement->type_enseignant === 'classe' ? 1 : 0) === '0' ? 'selected' : '' }}>
                            Non
                        </option>
                    </select>
                </div>

                <div id="en-classe-fixed-wrapper" class="hidden">
                    <label class="gesper-label">En classe</label>
                    <input type="text" value="Non applicable" class="gesper-input bg-gray-100" readonly>
                </div>

                <div>
                    <label for="montant_logement" class="gesper-label">Montant logement</label>
                    <input type="number" step="0.01" min="0" name="montant_logement" id="montant_logement"
                        value="{{ old('montant_logement', $logement->montant_logement) }}" class="gesper-input">
                    @error('montant_logement')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $logement->exists ? $logement->actif : true) ? 'checked' : '' }}>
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
        document.addEventListener('DOMContentLoaded', function() {
            const enseignant = document.getElementById('enseignant');
            const enClasseSelectWrapper = document.getElementById('en-classe-select-wrapper');
            const enClasseFixedWrapper = document.getElementById('en-classe-fixed-wrapper');
            const enClasseSelect = document.getElementById('en_classe');

            function toggleEnClasse() {
                if (enseignant.value === '1') {
                    enClasseSelectWrapper.classList.remove('hidden');
                    enClasseFixedWrapper.classList.add('hidden');
                } else {
                    enClasseSelect.value = '0';
                    enClasseSelectWrapper.classList.add('hidden');
                    enClasseFixedWrapper.classList.remove('hidden');
                }
            }

            toggleEnClasse();
            enseignant.addEventListener('change', toggleEnClasse);
        });
    </script>
@endsection
