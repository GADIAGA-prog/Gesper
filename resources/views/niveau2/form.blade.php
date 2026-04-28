@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $niveau2->exists ? 'Modifier le niveau 2' : 'Nouveau niveau 2' }}
            </h1>

            <form method="POST" action="{{ $niveau2->exists ? route('niveau2.update', $niveau2) : route('niveau2.store') }}"
                class="space-y-6">
                @csrf
                @if ($niveau2->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="niveau1_id" class="gesper-label">Niveau 1</label>
                    <select name="niveau1_id" id="niveau1_id" class="gesper-select">
                        <option value="">Sélectionner un niveau 1</option>
                        @foreach ($niveaux1 as $niveau1)
                            <option value="{{ $niveau1->id }}"
                                {{ old('niveau1_id', $niveau2->niveau1_id) == $niveau1->id ? 'selected' : '' }}>
                                {{ $niveau1->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('niveau1_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="gesper-label">Code</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $niveau2->code) }}"
                        class="gesper-input">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="libelle" class="gesper-label">Libellé</label>
                    <input type="text" name="libelle" id="libelle" value="{{ old('libelle', $niveau2->libelle) }}"
                        class="gesper-input">
                    @error('libelle')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $niveau2->exists ? $niveau2->actif : true) ? 'checked' : '' }}>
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
