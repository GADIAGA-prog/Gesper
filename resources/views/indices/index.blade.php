@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Parametrage</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Gestion des indices</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-500">
                    Tableau compact, scrollable et pret pour l'import des indices par echelon.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('indices.create') }}" class="gesper-btn-add">Ajouter</a>
                <a href="{{ route('indices.export') }}" class="gesper-btn-export">Export Excel</a>

                <form action="{{ route('indices.import') }}" method="POST" enctype="multipart/form-data"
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
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div class="text-sm text-slate-600">
                    Total : <span class="font-semibold text-slate-900">{{ $items->count() }}</span> indices
                </div>
                <div class="text-xs font-medium uppercase tracking-[0.2em] text-slate-400">Scroll horizontal et vertical</div>
            </div>

            <div class="max-h-[68vh] overflow-auto">
                <table class="min-w-[1100px] w-full text-sm">
                    <thead class="sticky top-0 z-10 bg-slate-100 text-slate-700">
                        <tr>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">No</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Categorie</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Echelle</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Classe</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Echelon</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Indice</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Solde indiciaire</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">IR</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">CARFO</th>
                            <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($items as $index => $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">{{ optional($item->echelon->classe->echelle->categorie)->libelle ?? '-' }}</td>
                                <td class="px-4 py-3">{{ optional($item->echelon->classe->echelle)->libelle ?? '-' }}</td>
                                <td class="px-4 py-3">{{ optional($item->echelon->classe)->libelle ?? '-' }}</td>
                                <td class="px-4 py-3">{{ optional($item->echelon)->libelle ?? '-' }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->indice }}</td>
                                <td class="px-4 py-3">{{ number_format($item->solde_indiciaire, 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($item->ir, 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">{{ number_format($item->carfo, 0, ',', ' ') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('indices.edit', $item) }}" class="gesper-btn-edit">Modifier</a>
                                        <form action="{{ route('indices.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Confirmer la suppression ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="gesper-btn-delete">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-10 text-center text-slate-500">
                                    Aucun indice enregistre.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @include('partials.import-template', [
            'title' => 'Modele de table import - indices',
            'description' => "Le fichier doit contenir le code d'echelon existant et la valeur d'indice.",
            'columns' => ['echelon_code', 'indice'],
            'example' => ['ECH-01', '542'],
            'formats' => ['xlsx', 'xls', 'csv'],
        ])
    </div>
@endsection
