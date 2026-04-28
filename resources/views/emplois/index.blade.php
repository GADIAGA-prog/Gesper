@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Emplois</h1>
                <p class="text-sm text-slate-500">Parametrage des emplois avec import, export et suivi des statuts.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('emplois.create') }}" class="gesper-btn-add">
                    Ajouter
                </a>

                <a href="{{ route('emplois.export') }}" class="gesper-btn-export">
                    Export Excel
                </a>

                <form action="{{ route('emplois.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
                    @csrf
                    <input type="file" name="file" required class="gesper-file-input max-w-xs">
                    <button type="submit" class="gesper-btn-import">
                        Import
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="gesper-alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="gesper-alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="gesper-card overflow-hidden">
            <div class="border-b border-slate-200 px-5 py-4 text-sm text-slate-600">
                Total : <span class="font-semibold text-slate-900">{{ $emplois->count() }}</span> emplois
            </div>

            <div class="gesper-table-wrapper">
                <table class="gesper-table">
                    <thead>
                        <tr>
                            <th class="w-20">No</th>
                            <th class="w-32">Code</th>
                            <th>Libelle</th>
                            <th class="w-32">Enseignant</th>
                            <th class="w-28">Actif</th>
                            <th class="w-52">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($emplois as $index => $emploi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="font-semibold text-slate-900">{{ $emploi->code }}</td>
                                <td>{{ $emploi->libelle }}</td>
                                <td>{{ $emploi->enseignant ? 'Oui' : 'Non' }}</td>
                                <td>{{ $emploi->actif ? 'Actif' : 'Inactif' }}</td>
                                <td>
                                    <div class="flex items-center gap-2 whitespace-nowrap">
                                        <a href="{{ route('emplois.edit', $emploi) }}" class="gesper-btn-edit">
                                            Modifier
                                        </a>

                                        <form action="{{ route('emplois.destroy', $emploi) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="gesper-btn-delete"
                                                onclick="return confirm('Supprimer ?')">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500">
                                    Aucun emploi trouve.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @include('import-template-auto')
    </div>
@endsection
