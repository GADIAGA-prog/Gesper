<x-guest-layout>
    <x-auth-session-status class="mb-4 rounded-2xl border border-blue-200/70 bg-white/55 px-4 py-3 text-sm text-blue-900" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="mb-2 block text-sm font-medium text-slate-800" />
            <x-text-input id="email"
                class="block w-full rounded-2xl border border-white/80 bg-white/78 px-4 py-3 text-slate-900 shadow-sm outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Mot de passe')" class="mb-2 block text-sm font-medium text-slate-800" />
            <x-text-input id="password"
                class="block w-full rounded-2xl border border-white/80 bg-white/78 px-4 py-3 text-slate-900 shadow-sm outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100"
                type="password"
                name="password"
                required
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div class="flex items-center justify-between gap-4 pt-1">
            <label for="remember_me" class="inline-flex items-center gap-3 text-sm text-slate-700">
                <input id="remember_me"
                    type="checkbox"
                    class="h-4 w-4 rounded border-slate-300 bg-white/80 text-blue-700 focus:ring-2 focus:ring-blue-200"
                    name="remember">
                <span>Se souvenir de moi</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="flex w-full items-center justify-center rounded-2xl border-0 bg-blue-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:bg-blue-800 active:bg-blue-900">
                {{ __('Se connecter') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
