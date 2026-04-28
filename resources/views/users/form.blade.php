@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-200 p-6">

        <form method="POST"
              action="{{ isset($user) ? route('users.update',$user) : route('users.store') }}">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            <div class="grid grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium">Nom</label>
                    <input type="text" name="name"
                           value="{{ $user->name ?? '' }}"
                           class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email" name="email"
                           value="{{ $user->email ?? '' }}"
                           class="mt-1 w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Mot de passe</label>
                    <input type="password" name="password"
                           class="mt-1 w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mt-6">
                <h3 class="font-semibold mb-2">Rôles</h3>
                <div class="flex flex-wrap gap-3">
                    @foreach($roles as $role)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="roles[]"
                                   value="{{ $role->name }}"
                                   {{ isset($user) && $user->hasRole($role->name) ? 'checked' : '' }}>
                            {{ $role->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                <h3 class="font-semibold mb-2">Permissions directes</h3>
                <div class="grid grid-cols-3 gap-3">
                    @foreach($permissions as $perm)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="permissions[]"
                                   value="{{ $perm->name }}"
                                   {{ isset($user) && $user->hasPermissionTo($perm->name) ? 'checked' : '' }}>
                            {{ $perm->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                <button class="px-4 py-2 bg-emerald-600 text-white rounded">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection