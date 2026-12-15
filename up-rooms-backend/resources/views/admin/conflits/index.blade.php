<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Centre de Gestion des Conflits</h2>
            <p class="text-xs text-slate-500 mt-0.5">Détection automatique des chevauchements et dépassements de capacité, résolution et traçabilité.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('admin.conflits.scan') }}">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-sm transition">
                    Lancer un scan
                </button>
            </form>
            <button type="button" x-data @click="$dispatch('open-conflit-create')" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                + Signaler un conflit
            </button>
        </div>
    </x-slot>

    <div x-data="{ showCreate: false }" @open-conflit-create.window="showCreate = true" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-red-200 p-4">
                <div class="text-xs font-semibold text-red-600 uppercase">Ouverts</div>
                <div class="text-2xl font-bold text-red-700 mt-1">{{ $counts['ouvert'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-amber-200 p-4">
                <div class="text-xs font-semibold text-amber-600 uppercase">Critiques ouverts</div>
                <div class="text-2xl font-bold text-amber-700 mt-1">{{ $counts['critique'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-emerald-200 p-4">
                <div class="text-xs font-semibold text-emerald-600 uppercase">Résolus</div>
                <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $counts['resolu'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs font-semibold text-slate-500 uppercase">Ignorés</div>
                <div class="text-2xl font-bold text-slate-800 mt-1">{{ $counts['ignore'] }}</div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.conflits.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
            <select name="statut" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les statuts</option>
                <option value="ouvert" @selected(request('statut') === 'ouvert')>Ouvert</option>
                <option value="resolu" @selected(request('statut') === 'resolu')>Résolu</option>
                <option value="ignore" @selected(request('statut') === 'ignore')>Ignoré</option>
            </select>
            <select name="severite" class="rounded-lg border-slate-300 text-sm">
                <option value="">Toutes sévérités</option>
                <option value="critique" @selected(request('severite') === 'critique')>Critique</option>
                <option value="souple" @selected(request('severite') === 'souple')>Souple</option>
            </select>
            <select name="type" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les types</option>
                @foreach (['double_reservation' => 'Double réservation', 'capacite' => 'Capacité', 'enseignant' => 'Enseignant', 'equipement' => 'Équipement', 'pause' => 'Pause'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold">Filtrer</button>
                <a href="{{ route('admin.conflits.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="divide-y divide-slate-100">
                @forelse ($conflits as $conflit)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-slate-800">{{ $conflit->reference }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $conflit->severite === 'critique' ? 'bg-red-600 text-white' : 'bg-amber-500 text-white' }}">{{ $conflit->severite }}</span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-semibold">{{ str_replace('_', ' ', ucfirst($conflit->type)) }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ match($conflit->statut) {
                                    'ouvert' => 'bg-red-100 text-red-800',
                                    'resolu' => 'bg-emerald-100 text-emerald-800',
                                    default => 'bg-slate-200 text-slate-700',
                                } }}">{{ ucfirst($conflit->statut) }}</span>
                                @if ($conflit->salle)
                                    <span class="text-xs text-slate-500">• Salle : <strong>{{ $conflit->salle->nom }}</strong></span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-700">{{ $conflit->description }}</p>
                            @if ($conflit->resolPar)
                                <p class="text-xs text-slate-400">Traité par {{ $conflit->resolPar->name }} le {{ $conflit->resolu_le?->format('d/m/Y H:i') }}</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            @if ($conflit->statut === 'ouvert')
                                <form method="POST" action="{{ route('admin.conflits.resolve', $conflit) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Résoudre</button>
                                </form>
                                <form method="POST" action="{{ route('admin.conflits.ignore', $conflit) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold">Ignorer</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.conflits.reopen', $conflit) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-100">Réouvrir</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.conflits.destroy', $conflit) }}" onsubmit="return confirm('Supprimer ce conflit ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-red-600 hover:bg-red-50 text-xs font-semibold">Supprimer</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-500">Aucun conflit enregistré.</div>
                @endforelse
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $conflits->links() }}</div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showCreate = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Signaler un conflit</h3>
                    <button type="button" @click="showCreate = false" class="text-slate-400">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.conflits.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Type *</label>
                            <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="double_reservation">Double réservation</option>
                                <option value="capacite">Capacité</option>
                                <option value="enseignant">Enseignant</option>
                                <option value="equipement">Équipement</option>
                                <option value="pause">Pause</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Sévérité *</label>
                            <select name="severite" required class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="critique">Critique</option>
                                <option value="souple">Souple</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Salle concernée</label>
                        <select name="salle_id" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="">Aucune / Générale</option>
                            @foreach ($salles as $s)
                                <option value="{{ $s->id }}">{{ $s->nom }} ({{ $s->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Description *</label>
                        <textarea name="description" rows="3" required class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
