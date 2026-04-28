@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between mb-5">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-3">Logement</h1>
                <a href="{{ route('logements.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-3">
                <form action="{{ route('logements.export') }}" method="GET">
                    <input type="hidden" name="categorie_id" value="{{ request('categorie_id') }}">
                    <input type="hidden" name="enseignant" value="{{ request('enseignant') }}">
                    <input type="hidden" name="en_classe" value="{{ request('en_classe') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('logements.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('logements.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-4">
            <div class="md:col-span-3">
                <select name="categorie_id" class="gesper-select">
                    <option value="">Toutes les categories</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}"
                            {{ (string) request('categorie_id') === (string) $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="enseignant" id="enseignant-filter" class="gesper-select">
                    <option value="">Tous</option>
                    <option value="1" {{ request('enseignant') === '1' ? 'selected' : '' }}>Oui</option>
                    <option value="0" {{ request('enseignant') === '0' ? 'selected' : '' }}>Non</option>
                </select>
            </div>

            <div class="md:col-span-2" id="en-classe-filter-wrapper">
                <select name="en_classe" id="en-classe-filter" class="gesper-select">
                    <option value="">Tous</option>
                    <option value="1" {{ request('en_classe') === '1' ? 'selected' : '' }}>Oui</option>
                    <option value="0" {{ request('en_classe') === '0' ? 'selected' : '' }}>Non</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Recherche par categorie ou montant" class="gesper-input">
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
                        <th class="w-20">No</th>
                        <th>Categorie</th>
                        <th>Enseignant</th>
                        <th>En classe</th>
                        <th>Montant logement</th>
                        <th>Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logements as $index => $logement)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $logement->categorie?->libelle }}</td>
                            <td>{{ $logement->enseignant ? 'Oui' : 'Non' }}</td>
                            <td>
                                @if (!$logement->enseignant)
                                    -
                                @else
                                    {{ $logement->type_enseignant === 'classe' ? 'Oui' : 'Non' }}
                                @endif
                            </td>
                            <td>{{ number_format($logement->montant_logement, 2, ',', ' ') }}</td>
                            <td>{{ $logement->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('logements.edit', $logement) }}" class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('logements.destroy', $logement) }}" method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce logement ?')">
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
                            <td colspan="7" class="text-center py-6 text-gray-500">
                                Aucun logement trouve.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const enseignantFilter = document.getElementById('enseignant-filter');
            const enClasseWrapper = document.getElementById('en-classe-filter-wrapper');
            const enClasseFilter = document.getElementById('en-classe-filter');

            function toggleEnClasseFilter() {
                if (enseignantFilter.value === '1') {
                    enClasseWrapper.classList.remove('hidden');
                } else {
                    enClasseFilter.value = '';
                    enClasseWrapper.classList.add('hidden');
                }
            }

            toggleEnClasseFilter();
            enseignantFilter.addEventListener('change', toggleEnClasseFilter);
        });
    </script>
@endsection
