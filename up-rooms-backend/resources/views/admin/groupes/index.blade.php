<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Groupes & Promotions</h2>
            <p class="text-xs text-slate-500 mt-0.5">Effectif cumulé : {{ number_format($totalEffectif, 0, ',', ' ') }} étudiants répartis par filière et niveau.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" x-data @click="$dispatch('open-groupe-import')" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold transition">
                Importer CSV
            </button>
            <button type="button" x-data @click="$dispatch('open-groupe-create')" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                + Nouveau groupe
            </button>
        </div>
    </x-slot>

    <div x-data="{ showCreate: false, showImport: false, editItem: null }"
         @open-groupe-create.window="showCreate = true"
         @open-groupe-import.window="showImport = true"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

        <!-- Filters -->
        <form method="GET" action="{{ route('admin.groupes.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher (code, nom, filière)..." class="rounded-lg border-slate-300 text-sm">
            <select name="entite_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Toutes les entités</option>
                @foreach ($entites as $entite)
                    <option value="{{ $entite->id }}" @selected(request('entite_id') == $entite->id)>{{ $entite->code }}</option>
                @endforeach
            </select>
            <select name="niveau" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les niveaux</option>
                @foreach (['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'] as $n)
                    <option value="{{ $n }}" @selected(request('niveau') === $n)>{{ $n }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold">Filtrer</button>
                <a href="{{ route('admin.groupes.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600">Reset</a>
            </div>
        </form>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Groupe</th>
                            <th class="px-4 py-3 text-left font-semibold">Entité</th>
                            <th class="px-4 py-3 text-left font-semibold">Filière & Niveau</th>
                            <th class="px-4 py-3 text-center font-semibold">Effectif</th>
                            <th class="px-4 py-3 text-left font-semibold">Responsable</th>
                            <th class="px-4 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($groupes as $groupe)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $groupe->nom }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ $groupe->code }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($groupe->entite)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold text-white" style="background-color: {{ $groupe->entite->couleur }}">
                                            {{ $groupe->entite->code }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 text-xs font-bold">{{ $groupe->niveau }}</span>
                                    <span class="text-xs text-slate-600 ml-1">{{ $groupe->filiere }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center font-bold text-slate-900">{{ $groupe->effectif }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">{{ $groupe->responsable ?? '—' }}</td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button" @click="editItem = {{ \Illuminate\Support\Js::from($groupe) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Modifier</button>
                                    <form method="POST" action="{{ route('admin.groupes.destroy', $groupe) }}" class="inline" onsubmit="return confirm('Supprimer ce groupe ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-slate-500">Aucun groupe enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $groupes->links() }}</div>
        </div>

        <!-- Import CSV Modal -->
        <div x-show="showImport" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showImport = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-bold text-slate-900">Importer des groupes (CSV)</h3>
                    <button type="button" @click="showImport = false" class="text-slate-400">✕</button>
                </div>
                <p class="text-xs text-slate-500 mb-4">Colonnes attendues : <code class="bg-slate-100 px-1 py-0.5 rounded">nom,code,entite_code,niveau,filiere,effectif</code></p>
                <form method="POST" action="{{ route('admin.groupes.import') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="file" name="file" accept=".csv,.txt" required class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700">
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showImport = false" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Importer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showCreate = false" class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Nouveau groupe</h3>
                    <button type="button" @click="showCreate = false" class="text-slate-400">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.groupes.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Code *</label>
                        <input type="text" name="code" required placeholder="FLASH-L1-A" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom *</label>
                        <input type="text" name="nom" required placeholder="Licence 1 Sociologie A" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Entité *</label>
                        <select name="entite_id" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($entites as $entite)
                                <option value="{{ $entite->id }}">{{ $entite->code }} — {{ $entite->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Niveau *</label>
                        <select name="niveau" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach (['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'] as $n)
                                <option value="{{ $n }}">{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Filière *</label>
                        <input type="text" name="filiere" required placeholder="Sociologie" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Effectif *</label>
                        <input type="number" name="effectif" required min="1" value="50" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Responsable</label>
                        <input type="text" name="responsable" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="editItem !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="editItem = null" class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Modifier le groupe</h3>
                    <button type="button" @click="editItem = null" class="text-slate-400">✕</button>
                </div>
                <form method="POST" :action="'{{ url('/admin/groupes') }}/' + (editItem ? editItem.id : '')" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Entité *</label>
                        <select name="entite_id" required :value="editItem?.entite_id" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($entites as $entite)
                                <option value="{{ $entite->id }}">{{ $entite->code }} — {{ $entite->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Niveau *</label>
                        <select name="niveau" required :value="editItem?.niveau" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach (['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'] as $n)
                                <option value="{{ $n }}">{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Filière *</label>
                        <input type="text" name="filiere" required :value="editItem?.filiere" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Effectif *</label>
                        <input type="number" name="effectif" required min="1" :value="editItem?.effectif" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Responsable</label>
                        <input type="text" name="responsable" :value="editItem?.responsable ?? ''" class="w-full rounded-lg border-slate-300 text-sm">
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
