@extends('layouts.app')

@section('content')
<div class="p-6 max-w-xl">

    <h2 class="text-xl font-semibold mb-4">Modifier Type Enseignant</h2>

    <form action="{{ route('type-enseignants.update', $type_enseignant) }}" method="POST" class="space-y-4">
        @method('PUT')
        @include('type_enseignants.form', ['item' => $type_enseignant])
    </form>

</div>
@endsection