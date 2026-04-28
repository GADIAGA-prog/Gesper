@csrf

<div>
    <label class="block text-sm font-medium mb-1">Code</label>
    <input type="text" name="code"
           value="{{ old('code', $item->code ?? '') }}"
           class="w-full border rounded px-3 py-2">
</div>

<div>
    <label class="block text-sm font-medium mb-1">Libellé</label>
    <input type="text" name="libelle"
           value="{{ old('libelle', $item->libelle ?? '') }}"
           class="w-full border rounded px-3 py-2">
</div>

<div class="flex gap-2">
    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Enregistrer
    </button>

    <a href="{{ route('type-enseignants.index') }}"
       class="bg-slate-200 hover:bg-slate-300 px-4 py-2 rounded">
        Retour
    </a>
</div>