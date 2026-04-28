@extends('layouts.app')

@section('page-title', 'Gestion des acces')
@section('page-subtitle', 'Utilisateurs, roles et permissions de la plateforme')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">Gestion des acces</h1>
                <p class="text-sm text-slate-500">Consultation des utilisateurs, roles et permissions.</p>
            </div>

            <div class="flex items-center gap-3">
                @cannot('users.manage')
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                        Lecture seule
                    </span>
                @endcannot

                @can('users.manage')
                    <a href="{{ route('users.create') }}"
                        class="gesper-btn-add">
                        + Nouvel utilisateur
                    </a>
                @endcan
            </div>
        </div>

        <div class="gesper-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-4 py-3">
                <div class="text-sm text-slate-600">
                    Total : <span class="font-semibold text-slate-900">{{ $users->count() }}</span>
                </div>
                <div class="text-xs text-slate-500">Module 1 - Spatie Permission</div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="sticky top-0 z-10 bg-white">
                        <tr class="border-b border-slate-200 text-left text-slate-600">
                            <th class="w-14 px-4 py-3">#</th>
                            <th class="px-4 py-3">Utilisateur</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Roles</th>
                            <th class="px-4 py-3">Permissions directes</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($users as $k => $u)
                            @php
                                $roleNames = $u->roles->pluck('name')->values();
                                $permNames = $u->permissions->pluck('name')->values();
                                $isAdmin = $roleNames->contains('ADMIN');
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-500">{{ $k + 1 }}</td>

                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="grid h-9 w-9 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">
                                            {{ strtoupper(mb_substr($u->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-medium text-slate-900">
                                                {{ $u->name }}
                                                @if($isAdmin)
                                                    <span class="ml-2 inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs text-emerald-800">
                                                        ADMIN
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-slate-500">ID: {{ $u->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-slate-700">{{ $u->email }}</td>

                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($roleNames as $r)
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-700">
                                                {{ $r }}
                                            </span>
                                        @empty
                                            <span class="text-xs text-slate-400">Aucun role</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($permNames as $p)
                                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-0.5 text-xs text-indigo-700">
                                                {{ $p }}
                                            </span>
                                        @empty
                                            <span class="text-xs text-slate-400">Aucune</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        @can('users.manage')
                                            <a href="{{ route('users.edit', $u) }}"
                                                class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs text-white transition hover:bg-indigo-500">
                                                Modifier
                                            </a>

                                            @if($u->id !== auth()->id())
                                                <form method="POST" action="{{ route('users.destroy', $u) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs text-white transition hover:bg-rose-500"
                                                        onclick="return confirm('Supprimer cet utilisateur ?')">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                                                Consultation
                                            </span>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                    Aucun utilisateur trouve.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="gesper-card p-6">
            <h2 class="mb-4 text-lg font-semibold text-slate-900">Hierarchie des acces</h2>

            @foreach(\Spatie\Permission\Models\Role::with('permissions', 'users')->get() as $role)
                <div class="mb-6 rounded-2xl border border-slate-200 p-4 last:mb-0">
                    <div class="font-semibold text-slate-800">{{ $role->name }}</div>

                    <div class="mt-2 text-sm text-slate-600">
                        Permissions :
                        @foreach($role->permissions as $perm)
                            <span class="mr-1 inline-block rounded bg-slate-100 px-2 py-1 text-xs">
                                {{ $perm->name }}
                            </span>
                        @endforeach
                    </div>

                    <div class="mt-2 text-sm text-slate-600">
                        Utilisateurs :
                        @foreach($role->users as $u)
                            <span class="mr-1 inline-block rounded bg-indigo-100 px-2 py-1 text-xs">
                                {{ $u->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
