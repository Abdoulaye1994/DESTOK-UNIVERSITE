<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Contrôle du Module IA</h2>
            <p class="text-xs text-slate-500 mt-0.5">Supervisez les conversations assistant DeepSeek et pilotez les générations intelligentes d'emplois du temps.</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $deepseekConfigured ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
            DeepSeek API : {{ $deepseekConfigured ? 'Configurée' : 'Mode Fallback local' }}
        </span>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Launch Generation Card -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h3 class="font-semibold text-slate-900 text-sm mb-3">Lancer une génération de planning tracée</h3>
            <form method="POST" action="{{ route('admin.ia.generate') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @csrf
                <input type="text" name="periode" required value="2026-W43" placeholder="Ex: 2026-W43" class="rounded-lg border-slate-300 text-sm">
                <select name="entite_id" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Toutes les entités</option>
                    @foreach ($entites as $e)
                        <option value="{{ $e->id }}">{{ $e->code }} — {{ $e->nom }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                    Exécuter la génération
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Generations History -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 font-semibold text-sm text-slate-900">
                    Historique des générations
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($generations as $gen)
                        <div class="p-4 flex items-center justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold text-slate-900">
                                    {{ $gen->periode }}
                                    @if ($gen->entite)
                                        <span class="text-xs font-normal text-slate-500">({{ $gen->entite->code }})</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ $gen->creneaux_crees }} créneaux • {{ $gen->conflits_detectes }} conflit(s) • {{ $gen->taux_occupation }}% occupation
                                </div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Par {{ $gen->user?->name ?? 'Système' }} • {{ $gen->created_at?->format('d/m/Y H:i') }}</div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $gen->statut === 'termine' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $gen->statut }} ({{ $gen->progress }}%)
                            </span>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-slate-500">Aucune génération enregistrée.</div>
                    @endforelse
                </div>
                <div class="px-4 py-3 border-t border-slate-100">{{ $generations->links() }}</div>
            </div>

            <!-- Conversations -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 font-semibold text-sm text-slate-900">
                    Conversations Assistant IA
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($conversations as $conv)
                        <div class="p-4 flex items-center justify-between gap-3 hover:bg-slate-50">
                            <a href="{{ route('admin.ia.index', ['conversation' => $conv->id]) }}" class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-slate-900 truncate">{{ $conv->titre }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ $conv->user?->name ?? 'Utilisateur' }} • {{ $conv->messages_count }} msg • {{ $conv->suggestions_count }} sugg.
                                </div>
                            </a>
                            <form method="POST" action="{{ route('admin.ia.conversations.destroy', $conv) }}" onsubmit="return confirm('Supprimer cette conversation ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Supprimer</button>
                            </form>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-slate-500">Aucune conversation IA enregistrée.</div>
                    @endforelse
                </div>
                <div class="px-4 py-3 border-t border-slate-100">{{ $conversations->links() }}</div>
            </div>
        </div>

        @if ($selectedConversation)
            <div class="bg-white rounded-xl border border-emerald-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 bg-emerald-50 border-b border-emerald-100 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-900 text-sm">Conversation : {{ $selectedConversation->titre }}</div>
                        <div class="text-xs text-slate-600">Initiée par {{ $selectedConversation->user?->name }}</div>
                    </div>
                    <a href="{{ route('admin.ia.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Fermer</a>
                </div>
                <div class="p-5 space-y-3 max-h-96 overflow-y-auto">
                    @foreach ($selectedConversation->messages as $msg)
                        <div class="flex {{ $msg->is_user ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xl rounded-xl px-4 py-2.5 text-sm {{ $msg->is_user ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-800' }}">
                                <div>{{ $msg->contenu }}</div>
                                @if (!empty($msg->suggestions))
                                    <div class="mt-2 pt-2 border-t border-slate-200/70 space-y-1">
                                        @foreach ($msg->suggestions as $sug)
                                            <div class="text-xs bg-white text-slate-800 rounded p-2">
                                                <strong>{{ $sug['nom_salle'] ?? 'Salle' }}</strong> ({{ $sug['capacite'] ?? '?' }} pl.) — Pertinence : {{ $sug['pertinence'] ?? '-' }}%
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
