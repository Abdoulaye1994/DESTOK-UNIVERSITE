<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Équipements & Maintenance</h2>
            <p class="text-xs text-slate-500 mt-0.5">Inventaire et état matériel des salles (projecteurs, climatisations, sonorisation, tableaux).</p>
        </div>
        <button type="button" x-data @click="$dispatch('open-equip-create')" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
            + Nouvel équipement
        </button>
    </x-slot>

    <div x-data="{ showCreate: false, editItem: null }" @open-equip-create.window="showCreate = true" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <form method="GET" action="{{ route('admin.equipements.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom d'équipement..." class="rounded-lg border-slate-300 text-sm">
            <select name="salle_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Toutes les salles</option>
                @foreach ($salles as $s)
                    <option value="{{ $s->id }}" @selected(request('salle_id') == $s->id)>{{ $s->nom }}</option>
                @endforeach
            </select>
            <select name="etat" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les états</option>
                <option value="bon" @selected(request('etat') === 'bon')>Bon état</option>
                <option value="usage" @selected(request('etat') === 'usage')>Usagé</option>
                <option value="maintenance" @selected(request('etat') === 'maintenance')>Maintenance</option>
                <option value="hs" @selected(request('etat') === 'hs')>Hors service</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold">Filtrer</button>
                <a href="{{ route('admin.equipements.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Équipement</th>
                            <th class="px-4 py-3 text-left font-semibold">Salle</th>
                            <th class="px-4 py-3 text-left font-semibold">État</th>
                            <th class="px-4 py-3 text-left font-semibold">Dernière maintenance</th>
                            <th class="px-4 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($equipements as $eq)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $eq->nom }}</td>
                                <td class="px-4 py-3.5 text-slate-700">{{ $eq->salle?->nom ?? '—' }} <span class="text-xs text-slate-400">({{ $eq->salle?->code }})</span></td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ match($eq->etat) {
                                        'bon' => 'bg-emerald-100 text-emerald-800',
                                        'usage' => 'bg-blue-100 text-blue-800',
                                        'maintenance' => 'bg-amber-100 text-amber-800',
                                        'hs' => 'bg-red-100 text-red-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    } }}">
                                        {{ strtoupper($eq->etat) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">{{ $eq->derniere_maintenance?->format('d/m/Y') ?? '—' }}</td>
                                <td class="px-4 py-3.5 text-right space-x-2">
                                    <button type="button" @click="editItem = {{ \Illuminate\Support\Js::from([
                                        'id' => $eq->id,
                                        'salle_id' => $eq->salle_id,
                                        'nom' => $eq->nom,
                                        'etat' => $eq->etat,
                                        'derniere_maintenance' => $eq->derniere_maintenance?->format('Y-m-d'),
                                    ]) }}" class="text-xs font-semibold text-emerald-700">Modifier</button>
                                    <form method="POST" action="{{ route('admin.equipements.destroy', $eq) }}" class="inline" onsubmit="return confirm('Supprimer cet équipement ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-500">Aucun équipement enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $equipements->links() }}</div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showCreate = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Nouvel équipement</h3>
                    <button type="button" @click="showCreate = false" class="text-slate-400">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.equipements.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Salle *</label>
                        <select name="salle_id" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($salles as $s)
                                <option value="{{ $s->id }}">{{ $s->nom }} ({{ $s->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom *</label>
                        <input type="text" name="nom" required placeholder="Vidéoprojecteur Epson" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">État *</label>
                            <select name="etat" required class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="bon">Bon</option>
                                <option value="usage">Usagé</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="hs">Hors service</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Dernière maintenance</label>
                            <input type="date" name="derniere_maintenance" class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="editItem !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="editItem = null" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Modifier l'équipement</h3>
                    <button type="button" @click="editItem = null" class="text-slate-400">✕</button>
                </div>
                <form method="POST" :action="'{{ url('/admin/equipements') }}/' + (editItem ? editItem.id : '')" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Salle *</label>
                        <select name="salle_id" required :value="editItem?.salle_id" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($salles as $s)
                                <option value="{{ $s->id }}">{{ $s->nom }} ({{ $s->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom *</label>
                        <input type="text" name="nom" required :value="editItem?.nom" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">État *</label>
                            <select name="etat" required :value="editItem?.etat" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="bon">Bon</option>
                                <option value="usage">Usagé</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="hs">Hors service</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Dernière maintenance</label>
                            <input type="date" name="derniere_maintenance" :value="editItem?.derniere_maintenance ?? ''" class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editItem = null" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
