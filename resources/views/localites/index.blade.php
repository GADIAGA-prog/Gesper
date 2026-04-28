@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h1 class="mb-3 text-4xl font-bold text-gray-900">Localites</h1>
                <a href="{{ route('localites.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center">
                <form action="{{ route('localites.export') }}" method="GET">
                    <input type="hidden" name="zone_id" value="{{ request('zone_id') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('localites.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('localites.index') }}" class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-3">
                <select name="zone_id" class="gesper-select">
                    <option value="">Toutes les zones</option>
                    @foreach ($zones as $zone)
                        <option value="{{ $zone->id }}"
                            {{ (string) request('zone_id') === (string) $zone->id ? 'selected' : '' }}>
                            {{ $zone->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Recherche par region, province, localite, zone ou code" class="gesper-input">
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="gesper-btn-save w-full justify-center">
                    Filtrer
                </button>
            </div>
        </form>

        @if (session('success'))
            <div class="gesper-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="gesper-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="gesper-table-wrapper">
            <table class="gesper-table">
                <thead>
                    <tr>
                        <th class="w-20">No</th>
                        <th>Region</th>
                        <th>Province</th>
                        <th>Localite</th>
                        <th>Zone</th>
                        <th>Code</th>
                        <th>Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($localites as $index => $localite)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $localite->region ?: '-' }}</td>
                            <td>{{ $localite->provinces ?: '-' }}</td>
                            <td>{{ $localite->libelle }}</td>
                            <td>{{ $localite->zone?->libelle }}</td>
                            <td>{{ $localite->code }}</td>
                            <td>{{ $localite->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('localites.edit', $localite) }}" class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('localites.destroy', $localite) }}" method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette localite ?')">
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
                            <td colspan="8" class="py-6 text-center text-gray-500">
                                Aucune localite trouvee.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>
@endsection
