@extends('layouts.app')

@section('content')
<div class="p-6 max-w-xl">

    <h2 class="text-xl font-semibold mb-4">Nouveau Type Enseignant</h2>

    <form action="{{ route('type-enseignants.store') }}" method="POST" class="space-y-4">
        @include('type_enseignants.form')
    </form>

</div>
@endsection