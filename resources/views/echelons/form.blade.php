@extends('layouts.app')

@section('content')
    <div class="p-6">

        <div class="max-w-xl bg-white border rounded-lg p-6">

            <h2 class="text-xl font-semibold mb-6">{{ $title }}</h2>

            <form method="POST" action="{{ isset($echelon) ? route('echelons.update', $echelon) : route('echelons.store') }}">

                @csrf
                @if (isset($echelon))
                    @method('PUT')
                @endif


                <div class="mb-4">

                    <label class="block text-sm mb-1">Classe</label>

                    <select name="classe_id" class="w-full border rounded px-3 py-2" required>

                        <option value="">-- Choisir --</option>

                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}"
                                {{ old('classe_id', $echelon->classe_id ?? '') == $c->id ? 'selected' : '' }}>

                                {{ $c->echelle->categorie->code ?? '' }}
                                /
                                {{ $c->echelle->code ?? '' }}
                                /
                                {{ $c->code }}

                            </option>
                        @endforeach

                    </select>

                </div>


                <div class="mb-4">

                    <label class="block text-sm mb-1">Code</label>

                    <input type="text" name="code" value="{{ old('code', $echelon->code ?? '') }}"
                        class="w-full border rounded px-3 py-2" required>

                </div>


                <div class="mb-6">

                    <label class="block text-sm mb-1">Libellé</label>

                    <input type="text" name="libelle" value="{{ old('libelle', $echelon->libelle ?? '') }}"
                        class="w-full border rounded px-3 py-2" required>

                </div>


                <div class="flex gap-3">

                    <button class="bg-green-600 text-white px-4 py-2 rounded">
                        Enregistrer
                    </button>

                    <a href="{{ route('echelons.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Retour
                    </a>

                </div>

            </form>

        </div>

    </div>
@endsection
