@extends('layouts.app')

@section('content')

    <div class="p-6">

        <div class="max-w-xl bg-white border rounded-lg p-6">

            <h2 class="text-xl font-semibold mb-6">

                {{ $title }}

            </h2>


            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded mb-4">

                    <ul>

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
            @endif


            <form method="POST"
                action="{{ isset($programme) ? route('programmes.update', $programme) : route('programmes.store') }}">

                @csrf

                @if (isset($programme))
                    @method('PUT')
                @endif


                <div class="mb-4">

                    <label class="block text-sm mb-1">Code</label>

                    <input type="text" name="code" class="w-full border rounded px-3 py-2"
                        value="{{ old('code', $programme->code ?? '') }}" required>

                </div>


                <div class="mb-4">

                    <label class="block text-sm mb-1">Libellé</label>

                    <input type="text" name="libelle" class="w-full border rounded px-3 py-2"
                        value="{{ old('libelle', $programme->libelle ?? '') }}" required>

                </div>


                <div class="flex gap-2">

                    <button class="bg-green-600 text-white px-4 py-2 rounded">

                        Enregistrer

                    </button>


                    <a href="{{ route('programmes.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">

                        Annuler

                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection
