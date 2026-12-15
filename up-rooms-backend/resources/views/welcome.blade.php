<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>UP-ROOMS — Université de Parakou</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-950 text-white min-h-screen flex flex-col">
        <header class="border-b border-slate-800/80">
            <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center font-bold text-white shadow-lg">UP</div>
                    <div>
                        <div class="font-bold text-base tracking-tight">UP-ROOMS</div>
                        <div class="text-xs text-emerald-400">Université de Parakou</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-sm font-semibold transition">
                            Accéder au Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-sm font-semibold transition">
                            Se connecter
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg border border-slate-700 hover:bg-slate-800 text-sm font-medium transition">
                                Créer un compte
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main class="flex-1 flex items-center">
            <div class="max-w-6xl mx-auto px-6 py-16 grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-950 text-emerald-300 border border-emerald-800">
                        Backend Laravel Jetstream • API Sanctum • IA DeepSeek
                    </span>
                    <h1 class="mt-5 text-4xl sm:text-5xl font-bold tracking-tight leading-tight">
                        Centre de contrôle des salles & emplois du temps
                    </h1>
                    <p class="mt-4 text-slate-300 text-lg leading-relaxed">
                        Pilotez l'ensemble du patrimoine de salles de l'Université de Parakou : entités, groupes, cours, génération automatique du planning, détection des conflits, équipements, utilisateurs et module IA.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-semibold shadow-lg transition">
                                Ouvrir le panneau d'administration
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-semibold shadow-lg transition">
                                Connexion Administrateur
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800">
                        <div class="text-emerald-400 font-semibold text-sm">Gestion des Salles</div>
                        <p class="mt-2 text-sm text-slate-400">Suivi en temps réel des statuts (libre, occupée, réservée, maintenance, conflit) et des équipements.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800">
                        <div class="text-emerald-400 font-semibold text-sm">Planning & PDF</div>
                        <p class="mt-2 text-sm text-slate-400">Génération automatique des séances, ajustement manuel et export PDF officiel.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800">
                        <div class="text-emerald-400 font-semibold text-sm">Détection de Conflits</div>
                        <p class="mt-2 text-sm text-slate-400">Analyse des doubles réservations et dépassements de capacité avec résolution tracée.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800">
                        <div class="text-emerald-400 font-semibold text-sm">Sécurité Jetstream</div>
                        <p class="mt-2 text-sm text-slate-400">Authentification 2FA, gestion des rôles, tokens API Sanctum pour Flutter et journal d'audit.</p>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
