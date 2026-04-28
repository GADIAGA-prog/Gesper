@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-5">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-3">Spécifique harmonisé</h1>
                <a href="{{ route('specifiques_harmonises.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-3">
                <form action="{{ route('specifiques_harmonises.export') }}" method="GET">
                    <input type="hidden" name="emploi_code" value="{{ request('emploi_code') }}">
                    <input type="hidden" name="zone_code" value="{{ request('zone_code') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('specifiques_harmonises.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('specifiques_harmonises.index') }}"
            class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-4">
            <div class="md:col-span-3">
                <select name="emploi_code" class="gesper-select">
                    <option value="">Tous les emplois</option>
                    @foreach ($emplois as $emploi)
                        <option value="{{ $emploi->code }}"
                            {{ request('emploi_code') === $emploi->code ? 'selected' : '' }}>
                            {{ $emploi->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <select name="zone_code" class="gesper-select">
                    <option value="">Toutes les zones</option>
                    @foreach ($zones as $zone)
                        <option value="{{ $zone->code }}" {{ request('zone_code') === $zone->code ? 'selected' : '' }}>
                            {{ $zone->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Recherche par emploi, zone ou montant" class="gesper-input">
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="gesper-btn-save w-full justify-center">
                    Filtrer
                </button>
            </div>
        </form>

        @if (session('success'))
            <div class="gesper-alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="gesper-alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="gesper-alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="gesper-table-wrapper">
            <table class="gesper-table">
                <thead>
                    <tr>
                        <th class="w-20">N°</th>
                        <th>Code emploi</th>
                        <th>Emploi</th>
                        <th>Code zone</th>
                        <th>Zone</th>
                        <th>Montant spécifique harmonisé</th>
                        <th>Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($specifiquesHarmonises as $index => $specifiqueHarmonise)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $specifiqueHarmonise->emploi_code }}</td>
                            <td>{{ $specifiqueHarmonise->emploi?->libelle }}</td>
                            <td>{{ $specifiqueHarmonise->zone_code }}</td>
                            <td>{{ $specifiqueHarmonise->zone?->libelle }}</td>
                            <td>{{ number_format($specifiqueHarmonise->montant_specifique_harmonise, 2, ',', ' ') }}</td>
                            <td>{{ $specifiqueHarmonise->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('specifiques_harmonises.edit', $specifiqueHarmonise) }}"
                                        class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('specifiques_harmonises.destroy', $specifiqueHarmonise) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cet élément ?')">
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
                            <td colspan="8" class="text-center py-6 text-gray-500">
                                Aucun spécifique harmonisé trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>
@endsection
