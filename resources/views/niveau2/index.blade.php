@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-5">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-3">Niveau 2</h1>
                <a href="{{ route('niveau2.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-3">
                <form action="{{ route('niveau2.export') }}" method="GET">
                    <input type="hidden" name="niveau1_id" value="{{ request('niveau1_id') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('niveau2.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('niveau2.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-4">
            <div class="md:col-span-3">
                <select name="niveau1_id" class="gesper-select">
                    <option value="">Tous les niveaux 1</option>
                    @foreach ($niveaux1 as $niveau1)
                        <option value="{{ $niveau1->id }}"
                            {{ (string) request('niveau1_id') === (string) $niveau1->id ? 'selected' : '' }}>
                            {{ $niveau1->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Recherche par code, libellé ou niveau 1" class="gesper-input">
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
                        <th>Niveau 1</th>
                        <th>Code</th>
                        <th>Libellé</th>
                        <th>Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($niveaux2 as $index => $niveau2)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $niveau2->niveau1?->libelle }}</td>
                            <td>{{ $niveau2->code }}</td>
                            <td>{{ $niveau2->libelle }}</td>
                            <td>{{ $niveau2->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('niveau2.edit', $niveau2) }}" class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('niveau2.destroy', $niveau2) }}" method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce niveau 2 ?')">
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
                                Aucun niveau 2 trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>
@endsection
