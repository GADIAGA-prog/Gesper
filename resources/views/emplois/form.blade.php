@extends('layouts.app')

@section('content')

    <div class="p-6">

        <div class="max-w-xl bg-white border rounded-lg p-6">

            <h2 class="text-xl font-semibold mb-6">
                {{ $title }}
            </h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded mb-4">

                    <ul class="list-disc pl-5">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
            @endif


            <form method="POST" action="{{ $action }}">

                @csrf

                @if ($method != 'POST')
                    @method($method)
                @endif


                <div class="mb-4">

                    <label class="block text-sm mb-1">
                        Code
                    </label>

                    <input type="text" name="code" value="{{ old('code', $emploi->code ?? '') }}"
                        class="w-full border rounded p-2" required>

                </div>


                <div class="mb-4">

                    <label class="block text-sm mb-1">
                        Libellé
                    </label>

                    <input type="text" name="libelle" value="{{ old('libelle', $emploi->libelle ?? '') }}"
                        class="w-full border rounded p-2" required>

                </div>


                <div class="mb-4 flex items-center gap-2">

                    <input type="hidden" name="enseignant" value="0">

                    <input type="checkbox" name="enseignant" value="1"
                        {{ old('enseignant', $emploi->enseignant ?? 0) ? 'checked' : '' }}>

                    <label>
                        Enseignant
                    </label>

                </div>


                <div class="mb-6 flex items-center gap-2">

                    <input type="hidden" name="actif" value="0">

                    <input type="checkbox" name="actif" value="1"
                        {{ old('actif', $emploi->actif ?? 1) ? 'checked' : '' }}>

                    <label>
                        Actif
                    </label>

                </div>


                <div class="flex gap-3">

                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">

                        Enregistrer

                    </button>


                    <a href="{{ route('emplois.index') }}" class="bg-gray-500 px-4 py-2 rounded">

                        Retour

                    </a>

                </div>


            </form>

        </div>

    </div>

@endsection
