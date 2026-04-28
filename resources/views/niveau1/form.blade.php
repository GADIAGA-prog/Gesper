@extends('layouts.app')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-3xl">
            <h1 class="gesper-title">
                {{ $niveau1->exists ? 'Modifier le niveau 1' : 'Nouveau niveau 1' }}
            </h1>

            <form method="POST" action="{{ $niveau1->exists ? route('niveau1.update', $niveau1) : route('niveau1.store') }}"
                class="space-y-6">
                @csrf
                @if ($niveau1->exists)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="gesper-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="code" class="gesper-label">Code</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $niveau1->code) }}"
                        class="gesper-input">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="libelle" class="gesper-label">Libellé</label>
                    <input type="text" name="libelle" id="libelle" value="{{ old('libelle', $niveau1->libelle) }}"
                        class="gesper-input">
                    @error('libelle')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="actif" id="actif" value="1" class="gesper-checkbox"
                        {{ old('actif', $niveau1->exists ? $niveau1->actif : true) ? 'checked' : '' }}>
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
