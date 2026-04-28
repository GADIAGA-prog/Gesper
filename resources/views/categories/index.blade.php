@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Parametrage</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Categories</h1>
                <p class="mt-2 text-sm text-slate-500">Parametrage de la categorisation avec import et export.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('categories.create') }}" class="gesper-btn-add">Ajouter</a>
                <a href="{{ route('categories.export') }}" class="gesper-btn-export">Export Excel</a>

                <form action="{{ route('categories.import') }}" method="POST" enctype="multipart/form-data"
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

        @if ($errors->any())
            <div class="gesper-alert-error">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div class="text-sm text-slate-600">
                    Total : <span class="font-semibold text-slate-900">{{ $items->count() }}</span> categories
                </div>
                @php
                    $dir = request('direction', 'asc');
                    $next = $dir === 'asc' ? 'desc' : 'asc';
                @endphp
                <a href="{{ route('categories.index', ['sort' => 'code', 'direction' => $next]) }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                    Trier par code
                    <span>{{ $dir === 'asc' ? 'ASC' : 'DESC' }}</span>
                </a>
            </div>

            <div class="max-h-[68vh] overflow-auto">
                <table class="min-w-[760px] w-full text-sm">
                    <thead class="sticky top-0 z-10 bg-slate-100 text-slate-700">
                        <tr>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">No</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Code</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Libelle</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($items as $index => $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->code }}</td>
                                <td class="px-4 py-3">{{ $item->libelle }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('categories.edit', $item) }}" class="gesper-btn-edit">Modifier</a>
                                        <form action="{{ route('categories.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Confirmer la suppression ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="gesper-btn-delete">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-slate-500">Aucune categorie trouvee.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @include('partials.import-template', [
            'title' => 'Modele de table import - categories',
            'description' => 'La premiere ligne peut contenir les entetes Code et Libelle.',
            'columns' => ['Code', 'Libelle'],
            'example' => ['A', 'Categorie A'],
            'formats' => ['xlsx', 'xls'],
        ])
    </div>
@endsection
