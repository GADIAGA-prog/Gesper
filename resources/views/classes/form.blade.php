@extends('layouts.app')

@section('content')
    <div class="p-6">

        <div class="max-w-xl bg-white border rounded-lg p-6">

            <h2 class="text-xl font-semibold mb-6">{{ $title }}</h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form method="POST" action="{{ isset($classe) ? route('classes.update', $classe) : route('classes.store') }}">

                @csrf
                @if (isset($classe))
                    @method('PUT')
                @endif


                <div class="mb-4">

                    <label class="block text-sm mb-1">Échelle</label>

                    <select name="echelle_id" class="w-full border rounded px-3 py-2" required>

                        <option value="">-- Choisir --</option>

                        @foreach ($echelles as $e)
                            <option value="{{ $e->id }}"
                                {{ old('echelle_id', $classe->echelle_id ?? '') == $e->id ? 'selected' : '' }}>

                                {{ $e->code }}

                            </option>
                        @endforeach

                    </select>

                </div>


                <div class="mb-4">

                    <label class="block text-sm mb-1">Code</label>

                    <input type="text" name="code" value="{{ old('code', $classe->code ?? '') }}"
                        class="w-full border rounded px-3 py-2" required>

                </div>


                <div class="mb-6">

                    <label class="block text-sm mb-1">Libellé</label>

                    <input type="text" name="libelle" value="{{ old('libelle', $classe->libelle ?? '') }}"
                        class="w-full border rounded px-3 py-2" required>

                </div>


                <div class="flex gap-3">

                    <button class="bg-green-600 text-white px-4 py-2 rounded">
                        Enregistrer
                    </button>

                    <a href="{{ route('classes.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Retour
                    </a>

                </div>

            </form>

        </div>

    </div>
@endsection
1
