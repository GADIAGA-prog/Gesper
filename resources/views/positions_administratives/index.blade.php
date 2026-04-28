@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h1 class="mb-3 text-4xl font-bold text-gray-900">Positions administratives</h1>
                <a href="{{ route('positions-administratives.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center">
                <form action="{{ route('positions-administratives.export') }}" method="GET">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="nature" value="{{ request('nature') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('positions-administratives.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('positions-administratives.index') }}"
            class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-3">
                <select name="nature" class="gesper-select">
                    <option value="">Toutes les natures</option>
                    <option value="en_activite" {{ request('nature') === 'en_activite' ? 'selected' : '' }}>Activite</option>
                    <option value="sortie_temporaire" {{ request('nature') === 'sortie_temporaire' ? 'selected' : '' }}>
                        Sortie temporaire
                    </option>
                    <option value="sortie_definitive" {{ request('nature') === 'sortie_definitive' ? 'selected' : '' }}>
                        Sortie definitive
                    </option>
                </select>
            </div>

            <div class="md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Recherche par code, libelle ou nature" class="gesper-input">
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="gesper-btn-save w-full justify-center">
                    Filtrer
                </button>
            </div>
        </form>

        @if ($errors->any())
            <div class="gesper-alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="gesper-table-wrapper">
            <table class="gesper-table">
                <thead>
                    <tr>
                        <th class="w-20">No</th>
                        <th>Code</th>
                        <th>Libelle</th>
                        <th>Nature</th>
                        <th>Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($positionsAdministratives as $index => $positionAdministrative)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $positionAdministrative->code }}</td>
                            <td>{{ $positionAdministrative->libelle }}</td>
                            <td>{{ $positionAdministrative->nature_label }}</td>
                            <td>{{ $positionAdministrative->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('positions-administratives.edit', $positionAdministrative) }}"
                                        class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('positions-administratives.destroy', $positionAdministrative) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette position administrative ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="gesper-btn-delete">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-500">
                                Aucune position administrative trouvee.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>
@endsection
