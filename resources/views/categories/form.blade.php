@extends('layouts.app')

@section('content')

<div class="p-6">

<div class="max-w-lg bg-white border rounded-lg p-6">

<h2 class="text-xl font-semibold mb-6">

{{ $title }}

</h2>

<form method="POST"
action="{{ $categorie->id ? route('categories.update',$categorie) : route('categories.store') }}">

@csrf

@if($categorie->id)
@method('PUT')
@endif

<div class="mb-4">

<label class="block text-sm mb-1">
Code
</label>

<input type="text"
name="code"
value="{{ old('code',$categorie->code) }}"
class="w-full border rounded px-3 py-2">

</div>

<div class="mb-4">

<label class="block text-sm mb-1">
Libellé
</label>

<input type="text"
name="libelle"
value="{{ old('libelle',$categorie->libelle) }}"
class="w-full border rounded px-3 py-2">

</div>

<div class="flex gap-3">

<button class="bg-green-600 text-white px-4 py-2 rounded">
Enregistrer
</button>

<a href="{{ route('categories.index') }}"
class="bg-gray-500 text-white px-4 py-2 rounded">
Retour
</a>

</div>

</form>

</div>

</div>

@endsection