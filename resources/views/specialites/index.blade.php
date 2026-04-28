@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Specialites</h1>
                <p class="text-sm text-slate-500">Referentiel des specialites avec import et export des donnees.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('specialites.create') }}" class="gesper-btn-add">
                    Ajouter
                </a>

                <a href="{{ route('specialites.export') }}" class="gesper-btn-export">
                    Export Excel
                </a>

                <form action="{{ route('specialites.import') }}" method="POST" enctype="multipart/form-data"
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
                Total : <span class="font-semibold text-slate-900">{{ $specialites->count() }}</span> specialites
            </div>

            <div class="gesper-table-wrapper">
                <table class="gesper-table">
                    <thead>
                        <tr>
                            <th class="w-20">No</th>
                            <th class="w-36">Code</th>
                            <th>Libelle</th>
                            <th class="w-52">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($specialites as $index => $specialite)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="font-semibold text-slate-900">{{ $specialite->code }}</td>
                                <td>{{ $specialite->libelle }}</td>
                                <td>
                                    <div class="flex items-center gap-2 whitespace-nowrap">
                                        <a href="{{ route('specialites.edit', $specialite) }}" class="gesper-btn-edit">
                                            Modifier
                                        </a>

                                        <form method="POST" action="{{ route('specialites.destroy', $specialite) }}">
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
                                <td colspan="4" class="py-8 text-center text-slate-500">
                                    Aucune specialite trouvee.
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
