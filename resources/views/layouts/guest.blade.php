<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GESPER') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-hidden bg-white font-sans text-slate-900 antialiased">
        @php
            $drhLogoPath = public_path('images/drh-logo.png');
            $hasDrhLogo = file_exists($drhLogoPath);
            $drhLogoUrl = asset('images/drh-logo.png');
        @endphp
        <div class="relative min-h-screen overflow-hidden bg-white">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(59,130,246,0.08),_transparent_28rem)]"></div>
            <div class="absolute inset-x-0 top-0 h-40 bg-[linear-gradient(180deg,_rgba(255,255,255,0.96),_rgba(255,255,255,0))]"></div>

            <div class="relative z-10 flex min-h-screen items-center justify-center px-6 py-10">
                <div class="grid w-full max-w-7xl gap-10 xl:grid-cols-[0.9fr_1.1fr] xl:gap-14">
                    <div class="flex flex-col justify-between gap-8">
                        <div class="space-y-5">
                            <div class="inline-flex items-center rounded-full border border-blue-100 bg-white px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.28em] text-blue-700 shadow-sm">
                                Direction des Ressources Humaines
                            </div>
                            <div class="space-y-4">
                                <h1 class="text-5xl font-black tracking-tight text-slate-900 md:text-6xl">
                                    GESPER
                                </h1>
                                <p class="max-w-xl text-lg leading-8 text-slate-600">
                                    Plateforme de gestion du personnel avec un acces centralise aux donnees administratives,
                                    aux parametrages et aux indicateurs budgetaires.
                                </p>
                            </div>
                        </div>

                        <div class="hidden rounded-3xl border border-slate-200 bg-white/90 p-5 text-sm text-slate-600 shadow-sm xl:block">
                            Interface securisee reservee aux utilisateurs autorises.
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-[2.5rem] border border-slate-200/80 bg-white shadow-[0_40px_100px_-50px_rgba(15,23,42,0.45)]">
                        <div class="grid lg:grid-cols-[1.05fr_0.95fr]">
                            <div class="relative flex items-center justify-center overflow-hidden bg-[linear-gradient(145deg,_#eff6ff,_#ffffff_45%,_#dbeafe)] p-8 md:p-12">
                                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(37,99,235,0.12),_transparent_55%)]"></div>
                                <div class="relative space-y-6 text-center">
                                    @if ($hasDrhLogo)
                                        <img src="{{ $drhLogoUrl }}"
                                            alt="Logo DRH-MESFPT"
                                            class="mx-auto h-[24rem] max-w-full w-auto object-contain drop-shadow-[0_24px_45px_rgba(37,99,235,0.16)] md:h-[30rem]">
                                    @else
                                        <div class="flex h-96 w-full max-w-md items-center justify-center rounded-[3rem] border border-dashed border-blue-200 text-blue-300">
                                            Logo DRH
                                        </div>
                                    @endif

                                    <div class="space-y-2">
                                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-blue-700">
                                            DRH - MESFPT
                                        </p>
                                        <p class="mx-auto max-w-sm text-sm leading-6 text-slate-600">
                                            Espace institutionnel de gestion et de consultation des informations du personnel.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center bg-white p-8 md:p-10">
                                <div class="w-full">
                                    <div class="mb-5 flex items-center justify-between gap-4 text-slate-900">
                                        <div class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-blue-700">
                                            Connexion
                                        </div>
                                        @if ($hasDrhLogo)
                                            <img src="{{ $drhLogoUrl }}"
                                                alt="Logo DRH-MESFPT"
                                                class="h-14 w-auto object-contain lg:hidden">
                                        @endif
                                    </div>

                                    <div class="mb-8 space-y-3 text-slate-900">
                                        <h2 class="text-3xl font-black tracking-tight">Bienvenue</h2>
                                        <p class="text-sm leading-6 text-slate-600">
                                            Connectez-vous pour acceder a votre espace de travail GESPER.
                                        </p>
                                    </div>

                                    {{ $slot }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-white/90 p-5 text-sm text-slate-600 shadow-sm xl:hidden">
                        Interface securisee reservee aux utilisateurs autorises.
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
