@extends('layouts.app')

@section('content')
    <div class="p-6">

        <div class="max-w-xl bg-white border rounded-lg p-6">

            <h2 class="text-xl font-semibold mb-6">
                {{ $title }}
            </h2>


            <form method="POST" action="{{ isset($action) ? route('actions.update', $action) : route('actions.store') }}">

                @csrf

                @if (isset($action))
                    @method('PUT')
                @endif


                <div class="mb-4">

                    <label class="block text-sm mb-1">Programme</label>

                    <select name="programme_id" class="w-full border rounded px-3 py-2" required>

                        <option value="">Choisir</option>

                        @foreach ($programmes as $p)
                            <option value="{{ $p->id }}"
                                {{ old('programme_id', $action->programme_id ?? '') == $p->id ? 'selected' : '' }}>

                                {{ $p->code }} - {{ $p->libelle }}

                            </option>
                        @endforeach

                    </select>

                </div>


                <div class="mb-4">

                    <label class="block text-sm mb-1">Code</label>

                    <input type="text" name="code" class="w-full border rounded px-3 py-2"
                        value="{{ old('code', $action->code ?? '') }}" required>

                </div>


                <div class="mb-4">

                    <label class="block text-sm mb-1">Libellé</label>

                    <input type="text" name="libelle" class="w-full border rounded px-3 py-2"
                        value="{{ old('libelle', $action->libelle ?? '') }}" required>

                </div>

                <div class="flex gap-3">
                    <button class="bg-green-600 text-white px-4 py-2 rounded">
                        Enregistrer
                    </button>

                    <a href="{{ route('actions.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Retour
                </div>
            </form>

        </div>

    </div>
@endsection
