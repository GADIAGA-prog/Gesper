@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 mb-5 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h1 class="mb-3 text-4xl font-bold text-gray-900">Niveau 3</h1>
                <a href="{{ route('niveau3.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center">
                <form action="{{ route('niveau3.export') }}" method="GET">
                    <input type="hidden" name="niveau2_id" value="{{ request('niveau2_id') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('niveau3.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('niveau3.index') }}" class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-3">
                <select name="niveau2_id" class="gesper-select">
                    <option value="">Tous les niveaux 2</option>
                    @foreach ($niveaux2 as $niveau2)
                        <option value="{{ $niveau2->id }}"
                            {{ (string) request('niveau2_id') === (string) $niveau2->id ? 'selected' : '' }}>
                            {{ $niveau2->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Recherche par code, libelle ou niveau 2" class="gesper-input">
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
                        <th>Niveau 2</th>
                        <th>Code</th>
                        <th>Libelle</th>
                        <th>Localite</th>
                        <th>Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($niveaux3 as $index => $niveau3)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $niveau3->niveau2?->libelle }}</td>
                            <td>{{ $niveau3->code }}</td>
                            <td>{{ $niveau3->libelle }}</td>
                            <td>{{ $niveau3->resolved_localite_libelle ?? '-' }}</td>
                            <td>{{ $niveau3->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('niveau3.edit', $niveau3) }}" class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('niveau3.destroy', $niveau3) }}" method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce niveau 3 ?')">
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
                            <td colspan="7" class="py-6 text-center text-gray-500">
                                Aucun niveau 3 trouve.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>
@endsection
