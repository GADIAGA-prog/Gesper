@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-5">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-3">Technicité</h1>
                <a href="{{ route('technicites.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-3">
                <form action="{{ route('technicites.export') }}" method="GET">
                    <input type="hidden" name="echelle_code" value="{{ request('echelle_code') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('technicites.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('technicites.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-4">
            <div class="md:col-span-4">
                <select name="echelle_code" class="gesper-select">
                    <option value="">Toutes les échelles</option>
                    @foreach ($echelles as $echelle)
                        <option value="{{ $echelle->code }}"
                            {{ request('echelle_code') === $echelle->code ? 'selected' : '' }}>
                            {{ $echelle->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Recherche par catégorie, échelle ou montant" class="gesper-input">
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
                        <th>Libellé catégorie</th>
                        <th>Libellé échelle</th>
                        <th>Montant</th>
                        <th>Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($technicites as $index => $technicite)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $technicite->echelle?->categorie?->libelle }}</td>
                            <td>{{ $technicite->echelle?->libelle }}</td>
                            <td>{{ number_format($technicite->montant_technicite, 2, ',', ' ') }}</td>
                            <td>{{ $technicite->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('technicites.edit', $technicite) }}" class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('technicites.destroy', $technicite) }}" method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette technicité ?')">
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
                            <td colspan="6" class="text-center py-6 text-gray-500">
                                Aucune technicité trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>
@endsection
