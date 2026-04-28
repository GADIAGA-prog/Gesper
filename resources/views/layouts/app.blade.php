<!DOCTYPE html>
<html lang="fr">
<style>
    [x-cloak] {
        display: none !important;
    }
</style>

<head>
    <meta charset="UTF-8">
    <title>GESPER</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('sidebarMenu', (storageKey, initialOpen = null) => ({
            open: null,

            init() {
                const saved = localStorage.getItem(storageKey);

                if (saved) {
                    this.open = saved;
                }

                if (initialOpen) {
                    this.open = initialOpen;
                    localStorage.setItem(storageKey, initialOpen);
                }
            },

            toggle(key) {
                this.open = this.open === key ? null : key;

                if (this.open) {
                    localStorage.setItem(storageKey, this.open);
                } else {
                    localStorage.removeItem(storageKey);
                }
            },

            isOpen(key) {
                return this.open === key;
            }
        }));
    });
</script>

<body class="gesper-page font-sans antialiased">
    @php
        $currentRouteName = request()->route()?->getName() ?? '';
        $isIndexPage = \Illuminate\Support\Str::endsWith($currentRouteName, '.index') && $currentRouteName !== 'dashboard';
    @endphp

    <header class="gesper-app-header flex items-center justify-between px-5 lg:px-8">
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold tracking-[0.24em] text-slate-900 transition hover:text-blue-700">
            GESPER
        </a>

        <div class="flex items-center gap-3 text-sm">
            @guest
                <a href="{{ route('login') }}" class="rounded-xl bg-slate-900 px-4 py-2 font-medium text-white transition hover:bg-slate-800">
                    Se connecter
                </a>
            @else
                <div class="text-slate-700">
                    {{ auth()->user()->name }}
                    <span class="text-slate-400">({{ auth()->user()->email }})</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 font-medium text-white transition hover:bg-rose-700">
                        Deconnexion
                    </button>
                </form>
            @endguest
        </div>
    </header>

    <div class="gesper-shell flex">
        <aside class="gesper-sidebar hidden w-80 flex-col lg:flex">
            <div class="border-b border-slate-700 p-6">
                <div class="gesper-sidebar-brand">
                    <a href="{{ route('dashboard') }}" class="block text-2xl font-bold tracking-wide text-white transition hover:text-blue-200">
                        GESPER
                    </a>
                    <div class="mt-2 text-xs uppercase tracking-[0.2em] text-slate-400">
                        Gestion du Personnel
                    </div>
                    <div class="mt-4 inline-flex rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] font-medium uppercase tracking-[0.18em] text-slate-300">
                        Administration
                    </div>
                </div>
            </div>

            <nav class="flex-1 space-y-6 overflow-y-auto p-4 text-sm">
                <div class="gesper-sidebar-module">
                    <div class="mb-2 text-xs uppercase text-slate-500">Vue generale</div>
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}"
                            class="gesper-sidebar-link {{ request()->routeIs('dashboard') ? 'gesper-sidebar-link-active' : '' }}">
                            Tableau de bord
                        </a>
                    </div>
                </div>

                @canany(['users.manage', 'users.read'])
                    <div class="gesper-sidebar-module">
                        <div class="mb-2 text-xs uppercase text-slate-500">Gestion des acces</div>
                        <div class="space-y-1">
                            <a href="{{ route('users.index') }}"
                                class="gesper-sidebar-link {{ request()->routeIs('users.*') ? 'gesper-sidebar-link-active' : '' }}">
                                Utilisateurs
                            </a>
                        </div>
                    </div>
                @endcanany

                @can('parametrage.access')
                    @php
                        $parametrageOpen = match (true) {
                            request()->routeIs('emplois.*', 'fonctions.*', 'type-enseignants.*', 'specialites.*')
                                => 'specification',
                            request()->routeIs('categories.*', 'echelles.*', 'classes.*', 'echelons.*', 'indices.*')
                                => 'categorisation',
                            request()->routeIs(
                                'programmes.*',
                                'actions.*',
                                'zones.*',
                                'niveau1.*',
                                'niveau2.*',
                                'niveau3.*',
                                'niveau4.*',
                                'localites.*',
                                'positions-administratives.*',
                            )
                                => 'groupage',
                            request()->routeIs(
                                'logements.*',
                                'astreintes.*',
                                'technicites.*',
                                'specifiques_harmonises.*',
                                'agents.create',
                                'agents.edit',
                            )
                                => 'elements_salaire',
                            default => null,
                        };
                    @endphp

                    <div class="gesper-sidebar-module" x-data="sidebarMenu('sidebar_parametrage_open', @js($parametrageOpen))" x-init="init()">
                        <div class="mb-3 text-xs uppercase tracking-wider text-slate-500">
                            Parametrage
                        </div>

                        <div class="gesper-sidebar-groups space-y-3">
                            <div class="gesper-sidebar-group">
                                <button @click="toggle('specification')" class="gesper-sidebar-toggle flex items-center justify-between text-sm">
                                    <span>Specification</span>
                                    <span x-text="isOpen('specification') ? '-' : '+'"></span>
                                </button>

                                <div x-show="isOpen('specification')" x-cloak x-transition class="ml-4 mt-1 space-y-1 text-sm">
                                    <a href="{{ route('emplois.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('emplois.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Emploi
                                    </a>
                                    <a href="{{ route('fonctions.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('fonctions.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Fonction
                                    </a>
                                    <a href="{{ route('type-enseignants.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('type-enseignants.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Type enseignant
                                    </a>
                                    <a href="{{ route('specialites.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('specialites.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Specialite
                                    </a>
                                </div>
                            </div>

                            <div class="gesper-sidebar-group">
                                <button @click="toggle('categorisation')" class="gesper-sidebar-toggle flex items-center justify-between text-sm">
                                    <span>Categorisation</span>
                                    <span x-text="isOpen('categorisation') ? '-' : '+'"></span>
                                </button>

                                <div x-show="isOpen('categorisation')" x-cloak x-transition class="ml-4 mt-1 space-y-1 text-sm">
                                    <a href="{{ route('categories.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('categories.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Categorie
                                    </a>
                                    <a href="{{ route('echelles.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('echelles.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Echelles
                                    </a>
                                    <a href="{{ route('classes.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('classes.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Classes
                                    </a>
                                    <a href="{{ route('echelons.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('echelons.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Echelons
                                    </a>
                                    <a href="{{ route('indices.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('indices.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Indices
                                    </a>
                                </div>
                            </div>

                            <div class="gesper-sidebar-group">
                                <button @click="toggle('groupage')" class="gesper-sidebar-toggle flex items-center justify-between text-sm">
                                    <span>Groupage</span>
                                    <span x-text="isOpen('groupage') ? '-' : '+'"></span>
                                </button>

                                <div x-show="isOpen('groupage')" x-cloak x-transition class="ml-4 mt-1 space-y-1 text-sm">
                                    <a href="{{ route('programmes.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('programmes.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Programme budgetaire
                                    </a>
                                    <a href="{{ route('actions.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('actions.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Action
                                    </a>
                                    <a href="{{ route('zones.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('zones.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Zone
                                    </a>
                                    <a href="{{ route('positions-administratives.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('positions-administratives.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Position administrative
                                    </a>
                                    <a href="{{ route('niveau1.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('niveau1.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Niveau 1
                                    </a>
                                    <a href="{{ route('niveau2.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('niveau2.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Niveau 2
                                    </a>
                                    <a href="{{ route('niveau3.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('niveau3.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Niveau 3
                                    </a>
                                    <a href="{{ route('niveau4.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('niveau4.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Niveau 4
                                    </a>
                                    <a href="{{ route('localites.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('localites.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Localite
                                    </a>
                                </div>
                            </div>

                            <div class="gesper-sidebar-group">
                                <button @click="toggle('elements_salaire')" class="gesper-sidebar-toggle flex items-center justify-between text-sm">
                                    <span>Elements de salaire</span>
                                    <span x-text="isOpen('elements_salaire') ? '-' : '+'"></span>
                                </button>

                                <div x-show="isOpen('elements_salaire')" x-cloak x-transition class="ml-4 mt-1 space-y-1 text-sm">
                                    <a href="{{ route('logements.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('logements.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Logement
                                    </a>
                                    <a href="{{ route('astreintes.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('astreintes.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Astreinte
                                    </a>
                                    <a href="{{ route('technicites.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('technicites.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Technicite
                                    </a>
                                    <a href="{{ route('specifiques_harmonises.index') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('specifiques_harmonises.*') ? 'gesper-sidebar-link-active' : '' }}">
                                        Specifique harmonise
                                    </a>
                                    <a href="{{ route('agents.create') }}"
                                        class="gesper-sidebar-link {{ request()->routeIs('agents.create', 'agents.edit') ? 'gesper-sidebar-link-active' : '' }}">
                                        Exploitation reseau
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endcan

                @can('effectifs.access')
                    <div class="gesper-sidebar-module">
                        <div class="mb-2 text-xs uppercase text-slate-500">Gestion des effectifs</div>
                        <div class="space-y-1">
                            <a href="{{ route('base-definitive.index') }}"
                                class="gesper-sidebar-link {{ request()->routeIs('base-definitive.index', 'agents.*') ? 'gesper-sidebar-link-active' : '' }}">
                                Base principale
                            </a>
                            <a href="{{ route('sorties.temporaires') }}"
                                class="gesper-sidebar-link {{ request()->routeIs('sorties.temporaires') ? 'gesper-sidebar-link-active' : '' }}">
                                Sorties temporaires
                            </a>
                            <a href="{{ route('sorties.definitives') }}"
                                class="gesper-sidebar-link {{ request()->routeIs('sorties.definitives') ? 'gesper-sidebar-link-active' : '' }}">
                                Sorties definitives
                            </a>
                            <a href="{{ route('statistiques.effectifs') }}"
                                class="gesper-sidebar-link {{ request()->routeIs('statistiques.effectifs') ? 'gesper-sidebar-link-active' : '' }}">
                                Statistiques
                            </a>
                        </div>
                    </div>
                @endcan

                @can('budget.access')
                    <div class="gesper-sidebar-module">
                        <div class="mb-2 text-xs uppercase text-slate-500">Budgetisation</div>
                        <div class="space-y-1">
                            <a href="{{ route('base-salaire.index') }}"
                                class="gesper-sidebar-link {{ request()->routeIs('base-salaire.index') ? 'gesper-sidebar-link-active' : '' }}">
                                Base salaire
                            </a>
                            <a href="{{ route('tableau-ii.index') }}"
                                class="gesper-sidebar-link {{ request()->routeIs('tableau-ii.index') ? 'gesper-sidebar-link-active' : '' }}">
                                Tableau II-1
                            </a>
                            <a href="{{ route('statistiques.budget') }}"
                                class="gesper-sidebar-link {{ request()->routeIs('statistiques.budget') ? 'gesper-sidebar-link-active' : '' }}">
                                Statistiques
                            </a>
                        </div>
                    </div>
                @endcan
            </nav>

            <div class="border-t border-slate-700 p-4 text-xs text-slate-400">
                &copy; {{ date('Y') }} GESPER
            </div>
        </aside>

        <main class="flex min-w-0 flex-1 flex-col">
            @unless ($isIndexPage)
                <header class="gesper-topbar flex items-center justify-between">
                    <div>
                        <div class="gesper-topbar-title">@yield('page-title', 'Tableau de bord')</div>
                        <div class="mt-1 text-sm text-slate-500">@yield('page-subtitle', 'Pilotage et gestion du personnel')</div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600 shadow-sm">
                        {{ auth()->user()->name ?? 'Utilisateur' }}
                    </div>
                </header>
            @endunless

            <div class="gesper-content {{ $isIndexPage ? 'gesper-content-index' : '' }} flex-1 overflow-y-auto">
                @if (session('success'))
                    <div class="gesper-alert-success mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="gesper-alert-error mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>
