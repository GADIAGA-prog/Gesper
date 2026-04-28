@extends('layouts.app')

@section('content')

<div class="p-6 max-w-xl">

    <h1 class="text-xl font-semibold mb-4">
        {{ isset($fonction) ? 'Modifier Fonction' : 'Nouvelle Fonction' }}
    </h1>

    <form method="POST"
          action="{{ isset($fonction) ? route('fonctions.update', $fonction) : route('fonctions.store') }}"
          class="space-y-4">

        @csrf
        @if(isset($fonction))
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm mb-1">Code</label>
            <input type="text"
                   name="code"
                   value="{{ old('code', $fonction->code ?? '') }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-sm mb-1">Libellé</label>
            <input type="text"
                   name="libelle"
                   value="{{ old('libelle', $fonction->libelle ?? '') }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-sm mb-1">Indemnité</label>
            <input type="number"
                   name="indemnite"
                   value="{{ old('indemnite', $fonction->indemnite ?? 0) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="flex items-center space-x-2">
            <input type="checkbox"
                   name="actif"
                   value="1"
                   {{ old('actif', $fonction->actif ?? true) ? 'checked' : '' }}>
            <label>Actif</label>
        </div>

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Enregistrer
        </button>

    </form>

</div>

@endsection