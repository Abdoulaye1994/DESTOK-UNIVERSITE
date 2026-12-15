<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Gestion des Salles</h2>
            <p class="text-xs text-slate-500 mt-0.5">Créez, modifiez et pilotez le statut en temps réel des amphithéâtres et salles de cours.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.exports.salles.pdf') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold transition">
                Exporter PDF
            </a>
            <button type="button" x-data @click="$dispatch('open-salle-create')" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                + Nouvelle salle
            </button>
        </div>
    </x-slot>

    <div x-data="{ showCreate: false, editItem: null }" @open-salle-create.window="showCreate = true" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <!-- Filters -->
        <form method="GET" action="{{ route('admin.salles.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher (code, nom, bâtiment)..." class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <select name="entite_id" class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Toutes les entités</option>
                @foreach ($entites as $entite)
                    <option value="{{ $entite->id }}" @selected(request('entite_id') == $entite->id)>{{ $entite->code }} — {{ $entite->nom }}</option>
                @endforeach
            </select>
            <select name="type" class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Tous les types</option>
                @foreach (['Amphi', 'TD', 'TP', 'Labo', 'Info', 'Conférence'] as $t)
                    <option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            <select name="statut" class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Tous les statuts</option>
                @foreach (['libre' => 'Libre', 'occupee' => 'Occupée', 'reservee' => 'Réservée', 'maintenance' => 'Maintenance', 'conflit' => 'Conflit'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('statut') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Filtrer</button>
                <a href="{{ route('admin.salles.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">Reset</a>
            </div>
        </form>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Salle</th>
                            <th class="px-4 py-3 text-left font-semibold">Type & Capacité</th>
                            <th class="px-4 py-3 text-left font-semibold">Entité</th>
                            <th class="px-4 py-3 text-left font-semibold">Localisation</th>
                            <th class="px-4 py-3 text-left font-semibold">Statut rapide</th>
                            <th class="px-4 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($salles as $salle)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $salle->nom }}</div>
                                    <div class="text-xs text-slate-500 font-mono">{{ $salle->code }} • {{ $salle->equipements_count }} équip. • {{ $salle->plannings_count }} séances</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-semibold">{{ $salle->type }}</span>
                                    <div class="text-xs text-slate-600 mt-1">{{ $salle->capacite }} places</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($salle->entite)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold text-white" style="background-color: {{ $salle->entite->couleur }}">
                                            {{ $salle->entite->code }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">Commune</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">
                                    <div>{{ $salle->batiment }}</div>
                                    <div class="text-slate-400">Étage {{ $salle->etage }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <form method="POST" action="{{ route('admin.salles.statut', $salle) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="statut" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs font-semibold py-1 {{ match($salle->statut) {
                                            'libre' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
                                            'occupee' => 'bg-blue-50 text-blue-800 border-blue-300',
                                            'reservee' => 'bg-amber-50 text-amber-800 border-amber-300',
                                            'maintenance' => 'bg-slate-100 text-slate-800 border-slate-300',
                                            'conflit' => 'bg-red-50 text-red-800 border-red-300',
                                            default => 'bg-white text-slate-700',
                                        } }}">
                                            @foreach (['libre' => 'Libre', 'occupee' => 'Occupée', 'reservee' => 'Réservée', 'maintenance' => 'Maintenance', 'conflit' => 'Conflit'] as $k => $v)
                                                <option value="{{ $k }}" @selected($salle->statut === $k)>{{ $v }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button" @click="editItem = {{ \Illuminate\Support\Js::from($salle) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">
                                        Modifier
                                    </button>
                                    <form method="POST" action="{{ route('admin.salles.destroy', $salle) }}" class="inline" onsubmit="return confirm('Supprimer cette salle ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-slate-500">Aucune salle trouvée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">
                {{ $salles->links() }}
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showCreate = false" class="bg-white rounded-2xl shadow-xl max-w-xl w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Ajouter une salle</h3>
                    <button type="button" @click="showCreate = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.salles.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Code *</label>
                        <input type="text" name="code" required placeholder="A300" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom *</label>
                        <input type="text" name="nom" required placeholder="Amphi 300" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Type *</label>
                        <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach (['Amphi', 'TD', 'TP', 'Labo', 'Info', 'Conférence'] as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Capacité *</label>
                        <input type="number" name="capacite" required min="1" value="60" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Entité</label>
                        <select name="entite_id" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="">Commune / Non affectée</option>
                            @foreach ($entites as $entite)
                                <option value="{{ $entite->id }}">{{ $entite->code }} — {{ $entite->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bâtiment *</label>
                        <input type="text" name="batiment" required placeholder="Bloc A" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Étage *</label>
                        <input type="number" name="etage" required min="0" value="0" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Statut *</label>
                        <select name="statut" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="libre">Libre</option>
                            <option value="reservee">Réservée</option>
                            <option value="occupee">Occupée</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="conflit">Conflit</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Coordonnées GPS (optionnel)</label>
                        <input type="text" name="gps" placeholder="9.3372, 2.6303" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="editItem !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="editItem = null" class="bg-white rounded-2xl shadow-xl max-w-xl w-full p-6" x-if="editItem">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Modifier la salle</h3>
                    <button type="button" @click="editItem = null" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>
                <form method="POST" :action="'{{ url('/admin/salles') }}/' + (editItem ? editItem.id : '')" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Code *</label>
                        <input type="text" name="code" required :value="editItem?.code" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom *</label>
                        <input type="text" name="nom" required :value="editItem?.nom" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Type *</label>
                        <select name="type" required :value="editItem?.type" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach (['Amphi', 'TD', 'TP', 'Labo', 'Info', 'Conférence'] as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Capacité *</label>
                        <input type="number" name="capacite" required min="1" :value="editItem?.capacite" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Entité</label>
                        <select name="entite_id" :value="editItem?.entite_id ?? ''" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="">Commune / Non affectée</option>
                            @foreach ($entites as $entite)
                                <option value="{{ $entite->id }}">{{ $entite->code }} — {{ $entite->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bâtiment *</label>
                        <input type="text" name="batiment" required :value="editItem?.batiment" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Étage *</label>
                        <input type="number" name="etage" required min="0" :value="editItem?.etage" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Statut *</label>
                        <select name="statut" required :value="editItem?.statut" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="libre">Libre</option>
                            <option value="reservee">Réservée</option>
                            <option value="occupee">Occupée</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="conflit">Conflit</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Coordonnées GPS</label>
                        <input type="text" name="gps" :value="editItem?.gps ?? ''" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" @click="editItem = null" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
