@php
    $title = $title ?? 'Modele de table import';
    $description = $description ?? 'Respectez exactement les noms de colonnes du fichier Excel.';
    $columns = $columns ?? [];
    $example = $example ?? [];
    $formats = $formats ?? ['xlsx', 'xls', 'csv'];
@endphp

<div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
        <div class="space-y-1">
            <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $title }}</h3>
            <p class="text-sm text-slate-600">{{ $description }}</p>
        </div>
        <div class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-500">
            Formats : {{ implode(', ', $formats) }}
        </div>
    </div>

    <div class="mt-4 overflow-auto rounded-xl border border-slate-200 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-100 text-slate-700">
                <tr>
                    @foreach ($columns as $column)
                        <th class="border-b border-slate-200 px-4 py-3 text-left font-semibold">
                            {{ $column }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            @if (!empty($example))
                <tbody>
                    <tr class="text-slate-600">
                        @foreach ($example as $value)
                            <td class="border-b border-slate-100 px-4 py-3">
                                {{ $value }}
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            @endif
        </table>
    </div>
</div>
