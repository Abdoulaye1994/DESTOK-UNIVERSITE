<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Emploi du temps & Plannings</h2>
            <p class="text-xs text-slate-500 mt-0.5">Programmez les séances, lancez la génération automatique ou exportez le planning maître en PDF.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('admin.plannings.generate') }}" onsubmit="return confirm('Régénérer automatiquement tout le planning ? Les séances existantes seront remplacées.');">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold shadow-sm transition">
                    Générer automatiquement
                </button>
            </form>
            <a href="{{ route('admin.exports.planning.pdf') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold transition">
                Export PDF
            </a>
            <button type="button" x-data @click="$dispatch('open-planning-create')" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                + Ajouter une séance
            </button>
        </div>
    </x-slot>

    <div x-data="{ showCreate: false, editItem: null }" @open-planning-create.window="showCreate = true" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <form method="GET" action="{{ route('admin.plannings.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <select name="entite_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Toutes les entités</option>
                @foreach ($entites as $e)
                    <option value="{{ $e->id }}" @selected(request('entite_id') == $e->id)>{{ $e->code }}</option>
                @endforeach
            </select>
            <select name="salle_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Toutes les salles</option>
                @foreach ($salles as $s)
                    <option value="{{ $s->id }}" @selected(request('salle_id') == $s->id)>{{ $s->nom }} ({{ $s->code }})</option>
                @endforeach
            </select>
            <select name="jour" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les jours</option>
                @foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'] as $j)
                    <option value="{{ $j }}" @selected(request('jour') === $j)>{{ $j }}</option>
                @endforeach
            </select>
            <select name="statut" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les statuts</option>
                <option value="planifie" @selected(request('statut') === 'planifie')>Planifié</option>
                <option value="annule" @selected(request('statut') === 'annule')>Annulé</option>
                <option value="termine" @selected(request('statut') === 'termine')>Terminé</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold">Filtrer</button>
                <a href="{{ route('admin.plannings.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Créneau</th>
                            <th class="px-4 py-3 text-left font-semibold">Cours & Entité</th>
                            <th class="px-4 py-3 text-left font-semibold">Salle</th>
                            <th class="px-4 py-3 text-left font-semibold">Groupe</th>
                            <th class="px-4 py-3 text-left font-semibold">Statut</th>
                            <th class="px-4 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($plannings as $p)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="font-semibold text-slate-900">{{ $p->jour }}</div>
                                    <div class="text-xs text-slate-500">{{ substr($p->heure_debut, 0, 5) }} - {{ substr($p->heure_fin, 0, 5) }} • {{ $p->semaine }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $p->cours?->matiere ?? '—' }}</div>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        @if ($p->cours?->entite)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold text-white" style="background-color: {{ $p->cours->entite->couleur }}">{{ $p->cours->entite->code }}</span>
                                        @endif
                                        <span class="text-xs text-slate-500">{{ $p->cours?->enseignant }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-slate-900">{{ $p->salle?->nom ?? '—' }}</div>
                                    <div class="text-xs text-slate-500">{{ $p->salle?->capacite }} places</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-slate-800">{{ $p->groupe?->nom ?? '—' }}</div>
                                    <div class="text-xs text-slate-500">{{ $p->groupe?->effectif }} ét.</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ match($p->statut) {
                                        'planifie' => 'bg-emerald-100 text-emerald-800',
                                        'annule' => 'bg-red-100 text-red-800',
                                        'termine' => 'bg-slate-200 text-slate-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    } }}">
                                        {{ ucfirst($p->statut) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button" @click="editItem = {{ \Illuminate\Support\Js::from([
                                        'id' => $p->id,
                                        'cours_id' => $p->cours_id,
                                        'salle_id' => $p->salle_id,
                                        'groupe_id' => $p->groupe_id,
                                        'jour' => $p->jour,
                                        'heure_debut' => substr((string) $p->heure_debut, 0, 5),
                                        'heure_fin' => substr((string) $p->heure_fin, 0, 5),
                                        'semaine' => $p->semaine,
                                        'statut' => $p->statut,
                                    ]) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Modifier</button>
                                    <form method="POST" action="{{ route('admin.plannings.destroy', $p) }}" class="inline" onsubmit="return confirm('Supprimer cette séance ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-slate-500">Aucune séance programmée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $plannings->links() }}</div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showCreate = false" class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Ajouter une séance</h3>
                    <button type="button" @click="showCreate = false" class="text-slate-400">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.plannings.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cours *</label>
                        <select name="cours_id" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($cours as $c)
                                <option value="{{ $c->id }}">{{ $c->code }} — {{ $c->matiere }} ({{ $c->entite?->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Salle *</label>
                        <select name="salle_id" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($salles as $s)
                                <option value="{{ $s->id }}">{{ $s->nom }} ({{ $s->capacite }} pl.)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Groupe *</label>
                        <select name="groupe_id" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($groupes as $g)
                                <option value="{{ $g->id }}">{{ $g->nom }} ({{ $g->effectif }} ét.)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jour *</label>
                        <select name="jour" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'] as $j)
                                <option value="{{ $j }}">{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Semaine *</label>
                        <input type="text" name="semaine" required value="2026-W43" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Heure début *</label>
                        <input type="time" name="heure_debut" required value="08:00" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Heure fin *</label>
                        <input type="time" name="heure_fin" required value="10:00" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Statut *</label>
                        <select name="statut" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="planifie">Planifié</option>
                            <option value="annule">Annulé</option>
                            <option value="termine">Terminé</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Planifier</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="editItem !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="editItem = null" class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Modifier la séance</h3>
                    <button type="button" @click="editItem = null" class="text-slate-400">✕</button>
                </div>
                <form method="POST" :action="'{{ url('/admin/plannings') }}/' + (editItem ? editItem.id : '')" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cours *</label>
                        <select name="cours_id" required :value="editItem?.cours_id" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($cours as $c)
                                <option value="{{ $c->id }}">{{ $c->code }} — {{ $c->matiere }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Salle *</label>
                        <select name="salle_id" required :value="editItem?.salle_id" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($salles as $s)
                                <option value="{{ $s->id }}">{{ $s->nom }} ({{ $s->capacite }} pl.)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Groupe *</label>
                        <select name="groupe_id" required :value="editItem?.groupe_id" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($groupes as $g)
                                <option value="{{ $g->id }}">{{ $g->nom }} ({{ $g->effectif }} ét.)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jour *</label>
                        <select name="jour" required :value="editItem?.jour" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'] as $j)
                                <option value="{{ $j }}">{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Semaine *</label>
                        <input type="text" name="semaine" required :value="editItem?.semaine" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Heure début *</label>
                        <input type="time" name="heure_debut" required :value="editItem?.heure_debut" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Heure fin *</label>
                        <input type="time" name="heure_fin" required :value="editItem?.heure_fin" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Statut *</label>
                        <select name="statut" required :value="editItem?.statut" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="planifie">Planifié</option>
                            <option value="annule">Annulé</option>
                            <option value="termine">Terminé</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" @click="editItem = null" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
