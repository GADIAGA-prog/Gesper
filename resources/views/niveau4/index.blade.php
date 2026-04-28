@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 mb-5 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h1 class="mb-3 text-4xl font-bold text-gray-900">Niveau 4</h1>
                <a href="{{ route('niveau4.create') }}" class="gesper-btn-add">
                    + Ajouter
                </a>
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center">
                <form action="{{ route('niveau4.export') }}" method="GET">
                    <input type="hidden" name="niveau3_id" value="{{ request('niveau3_id') }}">
                    <input type="hidden" name="action_id" value="{{ request('action_id') }}">
                    <input type="hidden" name="localite_id" value="{{ request('localite_id') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="gesper-btn-export">
                        Export Excel
                    </button>
                </form>

                <form action="{{ route('niveau4.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="file" class="gesper-file-input min-w-[320px]" required>
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('niveau4.index') }}" class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-3">
                <select name="niveau3_id" class="gesper-select">
                    <option value="">Tous les niveaux 3</option>
                    @foreach ($niveaux3 as $niveau3)
                        <option value="{{ $niveau3->id }}"
                            {{ (string) request('niveau3_id') === (string) $niveau3->id ? 'selected' : '' }}>
                            {{ $niveau3->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="action_id" class="gesper-select">
                    <option value="">Toutes les actions</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action->id }}"
                            {{ (string) request('action_id') === (string) $action->id ? 'selected' : '' }}>
                            {{ $action->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="localite_id" class="gesper-select">
                    <option value="">Toutes les localites</option>
                    @foreach ($localites as $localite)
                        <option value="{{ $localite->id }}"
                            {{ (string) request('localite_id') === (string) $localite->id ? 'selected' : '' }}>
                            {{ $localite->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Recherche par code, libelle, action ou localite" class="gesper-input">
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
                        <th>Niveau 3</th>
                        <th>Action</th>
                        <th>Localite</th>
                        <th>Code</th>
                        <th>Libelle</th>
                        <th>Actif</th>
                        <th class="w-52">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($niveaux4 as $index => $niveau4)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $niveau4->niveau3?->libelle }}</td>
                            <td>{{ $niveau4->action?->libelle }}</td>
                            <td>{{ $niveau4->resolved_localite_libelle ?? '-' }}</td>
                            <td>{{ $niveau4->code }}</td>
                            <td>{{ $niveau4->libelle }}</td>
                            <td>{{ $niveau4->actif ? 'Oui' : 'Non' }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('niveau4.edit', $niveau4) }}" class="gesper-btn-edit">
                                        Modifier
                                    </a>

                                    <form action="{{ route('niveau4.destroy', $niveau4) }}" method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce niveau 4 ?')">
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
                                Aucun niveau 4 trouve.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('import-template-auto')
    </div>
@endsection
