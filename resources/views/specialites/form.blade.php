@extends('layouts.app')

@section('content')
    <div class="p-6 max-w-2xl">

        <div class="mb-6">
            <h2 class="text-xl font-semibold">{{ $title }}</h2>
            <p class="text-sm text-slate-500">Paramétrage → Spécification</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 rounded bg-red-50 border border-red-200 text-red-700">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $action }}" method="POST" class="space-y-4 bg-white border rounded-lg p-6">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div>
                <label class="block text-sm font-medium mb-1">Code</label>
                <input type="text" name="code" value="{{ old('code', $item->code ?? '') }}"
                    class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Libellé</label>
                <input type="text" name="libelle" value="{{ old('libelle', $item->libelle ?? '') }}"
                    class="w-full border rounded p-2" required>
            </div>

            <div class="flex gap-2 pt-2">
                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Enregistrer
                </button>

                <a href="{{ route('specialites.index') }}" class="bg-gray-500 px-4 py-2 rounded">
                    Retour
                </a>
            </div>
        </form>
    </div>
@endsection
