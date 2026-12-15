<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'UP-ROOMS — Administration' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <x-banner />

        @php
            $openConflictsCount = \App\Models\Conflit::where('statut', 'ouvert')->count();
            $navGroups = [
                'Pilotage' => [
                    ['label' => 'Tableau de bord', 'route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'home'],
                    ['label' => 'Emploi du temps', 'route' => 'admin.plannings.index', 'match' => 'admin.plannings.*', 'icon' => 'calendar'],
                    ['label' => 'Conflits', 'route' => 'admin.conflits.index', 'match' => 'admin.conflits.*', 'icon' => 'alert', 'badge' => $openConflictsCount],
                ],
                'Patrimoine & Académique' => [
                    ['label' => 'Salles', 'route' => 'admin.salles.index', 'match' => 'admin.salles.*', 'icon' => 'building'],
                    ['label' => 'Équipements', 'route' => 'admin.equipements.index', 'match' => 'admin.equipements.*', 'icon' => 'wrench'],
                    ['label' => 'Entités', 'route' => 'admin.entites.index', 'match' => 'admin.entites.*', 'icon' => 'layers'],
                    ['label' => 'Groupes', 'route' => 'admin.groupes.index', 'match' => 'admin.groupes.*', 'icon' => 'users'],
                    ['label' => 'Cours', 'route' => 'admin.cours.index', 'match' => 'admin.cours.*', 'icon' => 'book'],
                ],
                'Système & IA' => [
                    ['label' => 'Module IA', 'route' => 'admin.ia.index', 'match' => 'admin.ia.*', 'icon' => 'sparkles'],
                    ['label' => 'Utilisateurs', 'route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'shield'],
                    ['label' => 'Historique', 'route' => 'admin.historiques.index', 'match' => 'admin.historiques.*', 'icon' => 'clock'],
                ],
            ];
        @endphp

        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
            <!-- Mobile Sidebar Backdrop -->
            <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

            <!-- Left Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-100 transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto flex flex-col shrink-0">
                <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-emerald-600 text-white font-bold text-sm shadow">
                            UP
                        </div>
                        <div class="leading-tight">
                            <div class="font-bold text-white text-sm tracking-tight">UP-ROOMS</div>
                            <div class="text-[10px] font-medium text-emerald-400 uppercase tracking-wider">Panneau de contrôle</div>
                        </div>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                    @foreach ($navGroups as $groupLabel => $items)
                        <div>
                            <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                {{ $groupLabel }}
                            </div>
                            <div class="space-y-1">
                                @foreach ($items as $item)
                                    @php $active = request()->routeIs($item['match']); @endphp
                                    <a href="{{ route($item['route']) }}"
                                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition {{ $active ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                        <span>{{ $item['label'] }}</span>
                                        @if (!empty($item['badge']) && $item['badge'] > 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $active ? 'bg-white text-emerald-700' : 'bg-red-500 text-white' }}">
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div>
                        <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Compte & Sécurité
                        </div>
                        <div class="space-y-1">
                            <a href="{{ route('profile.show') }}"
                               class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('profile.show') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Mon profil & 2FA
                            </a>
                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <a href="{{ route('api-tokens.index') }}"
                                   class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('api-tokens.index') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    Tokens API Sanctum
                                </a>
                            @endif
                        </div>
                    </div>
                </nav>

                <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
                    <div class="font-medium text-slate-200 truncate">{{ Auth::user()->name }}</div>
                    <div class="flex items-center justify-between mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-900/80 text-emerald-300 font-medium">
                            {{ Auth::user()->roleLabel() }}
                        </span>
                        <span class="text-slate-500">v1.0</span>
                    </div>
                </div>
            </aside>

            <!-- Main Column -->
            <div class="flex-1 flex flex-col min-w-0">
                @livewire('navigation-menu')

                <!-- Page Heading -->
                @if (isset($header))
                    <header class="bg-white border-b border-slate-200">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-4">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Flash Alerts -->
                <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
                    @if (session('status'))
                        <div class="mt-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mt-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                            <div class="font-semibold mb-1">Veuillez corriger les erreurs suivantes :</div>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Page Content -->
                <main class="flex-1 py-6">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>
