@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-5">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-3">Astreinte</h1>
                <a href="{{ route('astreintes.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-3">
                <form action="{{ route('astreintes.export') }}" method="GET">
                    <input type="hidden" name="emploi_code" value="{{ request('emploi_code') }}">
                    <input type="hidden" name="zone_code" value="{{ request('zone_code') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('astreintes.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('astreintes.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-4">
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
            <table class="gesper-table w-full table-fixed">
                <thead>
                    <tr>
                        <th class="w-20">N°</th>
                        <th class="w-[50%]">Emploi</th>
                        <th class="w-48">Montant astreinte</th>
                        <th class="w-20">Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($astreintes as $index => $astreinte)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="max-w-[24rem] whitespace-normal leading-6">{{ $astreinte->emploi?->libelle ?? '-' }}</td>
                            <td>{{ number_format($astreinte->montant_astreinte, 2, ',', ' ') }}</td>
                            <td>{{ $astreinte->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                    <a href="{{ route('astreintes.edit', $astreinte) }}" class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('astreintes.destroy', $astreinte) }}" method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette astreinte ?')">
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
                            <td colspan="5" class="text-center py-6 text-gray-500">
                                Aucune astreinte trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>
@endsection
