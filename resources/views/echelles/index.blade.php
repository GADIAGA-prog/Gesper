@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Parametrage</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Echelles</h1>
                <p class="mt-2 text-sm text-slate-500">Chaque tableau reste lisible meme avec beaucoup de lignes.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('echelles.create') }}" class="gesper-btn-add">Ajouter</a>
                <a href="{{ route('echelles.export') }}" class="gesper-btn-export">Export Excel</a>

                <form action="{{ route('echelles.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
                    @csrf
                    <input type="file" name="file" required class="gesper-file-input max-w-xs">
                    <button type="submit" class="gesper-btn-import">Import</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="gesper-alert-success">{{ session('success') }}</div>
        @endif

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4 text-sm text-slate-600">
                Total : <span class="font-semibold text-slate-900">{{ $items->count() }}</span> echelles
            </div>

            <div class="max-h-[68vh] overflow-auto">
                <table class="min-w-[980px] w-full text-sm">
                    <thead class="sticky top-0 z-10 bg-slate-100 text-slate-700">
                        <tr>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">No</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Code</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Categorie</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Echelle</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Age depart retraite</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($items as $i => $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->code }}</td>
                                <td class="px-4 py-3">{{ $item->categorie->libelle }}</td>
                                <td class="px-4 py-3">{{ $item->libelle }}</td>
                                <td class="px-4 py-3">{{ $item->age_depart_retraite ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('echelles.edit', $item) }}" class="gesper-btn-edit">Modifier</a>
                                        <form action="{{ route('echelles.destroy', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="gesper-btn-delete">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @include('partials.import-template', [
            'title' => 'Modele de table import - echelles',
            'description' => 'Les colonnes doivent utiliser les codes deja existants des categories. L age de depart a la retraite est optionnel.',
            'columns' => ['categorie', 'code', 'libelle', 'age_depart_retraite'],
            'example' => ['A', '1', 'Echelle 1', '60'],
            'formats' => ['xlsx', 'xls'],
        ])
    </div>
@endsection
