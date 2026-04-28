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


            <form method="POST" action="{{ isset($zone) ? route('zones.update', $zone) : route('zones.store') }}">

                @csrf

                @if (isset($zone))
                    @method('PUT')
                @endif


                <div class="mb-4">

                    <label class="block text-sm mb-1">Code</label>

                    <input type="text" name="code" class="w-full border rounded px-3 py-2"
                        value="{{ old('code', $zone->code ?? '') }}" required>

                </div>


                <div class="mb-4">

                    <label class="block text-sm mb-1">Libellé</label>

                    <input type="text" name="libelle" class="w-full border rounded px-3 py-2"
                        value="{{ old('libelle', $zone->libelle ?? '') }}" required>

                </div>

                <div class="flex gap-3">

                    <button class="bg-green-600 text-white px-4 py-2 rounded">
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
