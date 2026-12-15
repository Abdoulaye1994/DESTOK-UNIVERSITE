<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">
                Tableau de bord — Contrôle UP-ROOMS
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Vue globale en temps réel des salles, entités, plannings, conflits et module IA.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('admin.plannings.generate') }}" onsubmit="return confirm('Régénérer automatiquement le planning ? Les séances actuelles seront recalculées.');">
                @csrf
                <button type="submit" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                    Générer le planning
                </button>
            </form>
            <form method="POST" action="{{ route('admin.conflits.scan') }}">
                @csrf
                <button type="submit" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-sm transition">
                    Scanner les conflits
                </button>
            </form>
            <a href="{{ route('admin.exports.planning.pdf') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold shadow-sm transition">
                Exporter Planning PDF
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- KPI Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.salles.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-emerald-300 transition shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Salles</span>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">{{ $stats['salles_libres'] }} libres</span>
                </div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['salles'] }}</div>
                <div class="mt-1 text-xs text-slate-500">Capacité totale : {{ number_format($stats['capacite_totale'], 0, ',', ' ') }} places</div>
            </a>

            <a href="{{ route('admin.plannings.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-emerald-300 transition shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Plannings</span>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ $stats['taux_occupation'] }}% occup.</span>
                </div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['plannings'] }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ $stats['cours'] }} cours enregistrés</div>
            </a>

            <a href="{{ route('admin.conflits.index') }}" class="bg-white rounded-xl border {{ $stats['conflits_ouverts'] > 0 ? 'border-red-300 bg-red-50/30' : 'border-slate-200' }} p-5 hover:border-red-400 transition shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Conflits ouverts</span>
                    @if ($stats['conflits_critiques'] > 0)
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-red-600 text-white">{{ $stats['conflits_critiques'] }} critiques</span>
                    @else
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">RAS</span>
                    @endif
                </div>
                <div class="mt-2 text-3xl font-bold {{ $stats['conflits_ouverts'] > 0 ? 'text-red-700' : 'text-slate-900' }}">{{ $stats['conflits_ouverts'] }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ $stats['equipements_alertes'] }} équipement(s) en alerte</div>
            </a>

            <a href="{{ route('admin.groupes.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-emerald-300 transition shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Groupes & Entités</span>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">{{ $stats['entites'] }} entités</span>
                </div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['groupes'] }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ number_format($stats['effectif_total'], 0, ',', ' ') }} étudiants • {{ $stats['utilisateurs'] }} comptes</div>
            </a>
        </div>

        <!-- Room Status Distribution Bar -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h3 class="font-semibold text-slate-900 text-sm">État du parc de salles</h3>
                <a href="{{ route('admin.salles.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Gérer toutes les salles →</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200">
                    <div class="text-xs text-emerald-700 font-medium">Libres</div>
                    <div class="text-2xl font-bold text-emerald-900 mt-1">{{ $stats['salles_libres'] }}</div>
                </div>
                <div class="p-3 rounded-lg bg-blue-50 border border-blue-200">
                    <div class="text-xs text-blue-700 font-medium">Occupées</div>
                    <div class="text-2xl font-bold text-blue-900 mt-1">{{ $stats['salles_occupees'] }}</div>
                </div>
                <div class="p-3 rounded-lg bg-amber-50 border border-amber-200">
                    <div class="text-xs text-amber-700 font-medium">Réservées</div>
                    <div class="text-2xl font-bold text-amber-900 mt-1">{{ $stats['salles_reservees'] }}</div>
                </div>
                <div class="p-3 rounded-lg bg-slate-100 border border-slate-200">
                    <div class="text-xs text-slate-700 font-medium">Maintenance</div>
                    <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['salles_maintenance'] }}</div>
                </div>
                <div class="p-3 rounded-lg bg-red-50 border border-red-200">
                    <div class="text-xs text-red-700 font-medium">En conflit</div>
                    <div class="text-2xl font-bold text-red-900 mt-1">{{ $stats['salles_conflit'] }}</div>
                </div>
            </div>
        </div>

        <!-- Middle Grid: Entities Breakdown & Open Conflicts -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Entities -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900 text-sm">Répartition par Entité (Facultés, Instituts & Écoles)</h3>
                    <a href="{{ route('admin.entites.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Gérer →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-2.5 text-left font-semibold">Entité</th>
                                <th class="px-4 py-2.5 text-center font-semibold">Salles</th>
                                <th class="px-4 py-2.5 text-center font-semibold">Groupes</th>
                                <th class="px-4 py-2.5 text-center font-semibold">Cours</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($entites as $entite)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $entite->couleur }}"></span>
                                            <div>
                                                <div class="font-semibold text-slate-900">{{ $entite->code }}</div>
                                                <div class="text-xs text-slate-500">{{ $entite->nom }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-medium text-slate-700">{{ $entite->salles_count }}</td>
                                    <td class="px-4 py-3 text-center font-medium text-slate-700">{{ $entite->groupes_count }}</td>
                                    <td class="px-4 py-3 text-center font-medium text-slate-700">{{ $entite->cours_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-6 text-center text-slate-500">Aucune entité enregistrée.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Open Conflicts -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900 text-sm">Conflits ouverts</h3>
                    <a href="{{ route('admin.conflits.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Tout voir →</a>
                </div>
                <div class="p-4 space-y-3 flex-1">
                    @forelse ($conflitsRecents as $conflit)
                        <div class="p-3 rounded-lg border {{ $conflit->severite === 'critique' ? 'border-red-200 bg-red-50/50' : 'border-amber-200 bg-amber-50/50' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-slate-800">{{ $conflit->reference }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase {{ $conflit->severite === 'critique' ? 'bg-red-600 text-white' : 'bg-amber-500 text-white' }}">
                                    {{ $conflit->severite }}
                                </span>
                            </div>
                            <p class="mt-1.5 text-xs text-slate-700 leading-relaxed">{{ $conflit->description }}</p>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-[11px] text-slate-500">{{ $conflit->salle?->nom ?? 'Général' }}</span>
                                <form method="POST" action="{{ route('admin.conflits.resolve', $conflit) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">
                                        Marquer résolu
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-sm text-slate-500">
                            Aucun conflit ouvert actuellement.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Bottom Grid: Recent Activity & AI Generations -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent History -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900 text-sm">Journal d'activité récent</h3>
                    <a href="{{ route('admin.historiques.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Historique complet →</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($historiquesRecents as $item)
                        <div class="px-5 py-3 flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xs font-semibold text-slate-900">
                                    <span class="inline-block px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 mr-1.5">{{ $item->action }}</span>
                                    {{ $item->entite_concernee }}
                                </div>
                                <p class="text-xs text-slate-600 mt-0.5">{{ $item->description }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-[11px] font-medium text-slate-700">{{ $item->user?->name ?? 'Système' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $item->created_at?->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-slate-500">
                            Aucune action enregistrée dans l'historique.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent AI Generations & Module Status -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900 text-sm">Module IA ({{ $stats['conversations_ia'] }} chats • {{ $stats['generations_ia'] }} générations)</h3>
                    <a href="{{ route('admin.ia.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Contrôler IA →</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($generationsRecentes as $gen)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div>
                                <div class="text-xs font-semibold text-slate-900">
                                    Période {{ $gen->periode }}
                                    @if ($gen->entite)
                                        <span class="text-slate-500 font-normal">— {{ $gen->entite->code }}</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $gen->creneaux_crees }} créneaux • {{ $gen->conflits_detectes }} conflit(s) • {{ $gen->taux_occupation }}% occupation
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase {{ $gen->statut === 'termine' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $gen->statut }}
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-slate-500">
                            Aucune génération IA lancée pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
