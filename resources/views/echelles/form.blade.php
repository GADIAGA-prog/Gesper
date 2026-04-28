@extends('layouts.app')

@section('content')
    <div class="p-6">
        <div class="max-w-xl rounded-lg border bg-white p-6">
            <h2 class="mb-6 text-xl font-semibold">{{ $title }}</h2>

            @if ($errors->any())
                <div class="mb-4 rounded border border-red-300 bg-red-100 p-3 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $item->id ? route('echelles.update', $item) : route('echelles.store') }}">
                @csrf
                @if ($item->id)
                    @method('PUT')
                @endif

                <div class="mb-4">
                    <label class="mb-1 block text-sm">Categorie</label>
                    <select name="categorie_id" class="w-full rounded border px-3 py-2" required>
                        <option value="">-- Choisir --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('categorie_id', $item->categorie_id) == $cat->id)>
                                {{ $cat->code }} - {{ $cat->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="mb-1 block text-sm">Code</label>
                    <input name="code" value="{{ old('code', $item->code) }}" class="w-full rounded border px-3 py-2"
                        required>
                </div>

                <div class="mb-4">
                    <label class="mb-1 block text-sm">Libelle</label>
                    <input name="libelle" value="{{ old('libelle', $item->libelle) }}"
                        class="w-full rounded border px-3 py-2" required>
                </div>

                <div class="mb-6">
                    <label class="mb-1 block text-sm">Age de depart a la retraite</label>
                    <input name="age_depart_retraite" type="number" min="1" max="100"
                        value="{{ old('age_depart_retraite', $item->age_depart_retraite) }}"
                        class="w-full rounded border px-3 py-2">
                    <p class="mt-1 text-xs text-slate-500">
                        Utilise pour calculer automatiquement la date de retraite des agents rattaches a cette echelle.
                    </p>
                </div>

                <div class="flex gap-3">
                    <button class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                        Enregistrer
                    </button>
                    <a href="{{ route('echelles.index') }}"
                        class="rounded bg-gray-500 px-4 py-2 text-white hover:bg-slate-600">
                        Retour
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
