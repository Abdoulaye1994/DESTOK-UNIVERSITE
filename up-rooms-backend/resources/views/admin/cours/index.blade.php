<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Catalogue des Cours</h2>
            <p class="text-xs text-slate-500 mt-0.5">Gérez les matières, enseignants, volumes horaires et rattachements pédagogiques.</p>
        </div>
        <button type="button" x-data @click="$dispatch('open-cours-create')" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
            + Nouveau cours
        </button>
    </x-slot>

    <div x-data="{ showCreate: false, editItem: null }" @open-cours-create.window="showCreate = true" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <form method="GET" action="{{ route('admin.cours.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Code, matière, enseignant..." class="rounded-lg border-slate-300 text-sm">
            <select name="entite_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Toutes les entités</option>
                @foreach ($entites as $entite)
                    <option value="{{ $entite->id }}" @selected(request('entite_id') == $entite->id)>{{ $entite->code }}</option>
                @endforeach
            </select>
            <select name="type" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les types</option>
                @foreach (['CM', 'TD', 'TP'] as $t)
                    <option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            <select name="semestre" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous semestres</option>
                <option value="S1" @selected(request('semestre') === 'S1')>Semestre 1</option>
                <option value="S2" @selected(request('semestre') === 'S2')>Semestre 2</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold">Filtrer</button>
                <a href="{{ route('admin.cours.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Cours</th>
                            <th class="px-4 py-3 text-left font-semibold">Type / Sem.</th>
                            <th class="px-4 py-3 text-left font-semibold">Entité & Groupe</th>
                            <th class="px-4 py-3 text-left font-semibold">Enseignant</th>
                            <th class="px-4 py-3 text-center font-semibold">Vol. / ECTS</th>
                            <th class="px-4 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($cours as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $item->matiere }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ $item->code }} • {{ $item->niveau }} • {{ $item->plannings_count }} séance(s)</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 text-xs font-bold">{{ $item->type }}</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-semibold ml-1">{{ $item->semestre }}</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($item->entite)
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold text-white" style="background-color: {{ $item->entite->couleur }}">{{ $item->entite->code }}</span>
                                    @endif
                                    <div class="text-xs text-slate-500 mt-1">{{ $item->groupe?->nom ?? 'Non affecté' }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-700">
                                    <div>{{ $item->enseignant ?? '—' }}</div>
                                    @if ($item->co_enseignant)
                                        <div class="text-slate-400">{{ $item->co_enseignant }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">
                                    {{ $item->volume_horaire }}h • {{ $item->ects }} ECTS
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button" @click="editItem = {{ \Illuminate\Support\Js::from($item) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Modifier</button>
                                    <form method="POST" action="{{ route('admin.cours.destroy', $item) }}" class="inline" onsubmit="return confirm('Supprimer ce cours ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-slate-500">Aucun cours enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $cours->links() }}</div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showCreate = false" class="bg-white rounded-2xl shadow-xl max-w-xl w-full p-6 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Nouveau cours</h3>
                    <button type="button" @click="showCreate = false" class="text-slate-400">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.cours.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Code *</label>
                        <input type="text" name="code" required placeholder="SOC101" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Matière *</label>
                        <input type="text" name="matiere" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Type *</label>
                        <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="CM">CM</option>
                            <option value="TD">TD</option>
                            <option value="TP">TP</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Semestre *</label>
                        <select name="semestre" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                        </select>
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
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Groupe</label>
                        <select name="groupe_id" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="">Aucun</option>
                            @foreach ($groupes as $g)
                                <option value="{{ $g->id }}">{{ $g->code }} — {{ $g->nom }}</option>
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
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Vol. horaire *</label>
                            <input type="number" name="volume_horaire" required min="1" value="20" class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">ECTS *</label>
                            <input type="number" name="ects" required min="1" value="6" class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Enseignant</label>
                        <input type="text" name="enseignant" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Co-enseignant</label>
                        <input type="text" name="co_enseignant" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Créer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="editItem !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="editItem = null" class="bg-white rounded-2xl shadow-xl max-w-xl w-full p-6 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Modifier le cours</h3>
                    <button type="button" @click="editItem = null" class="text-slate-400">✕</button>
                </div>
                <form method="POST" :action="'{{ url('/admin/cours') }}/' + (editItem ? editItem.id : '')" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Code *</label>
                        <input type="text" name="code" required :value="editItem?.code" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Matière *</label>
                        <input type="text" name="matiere" required :value="editItem?.matiere" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Type *</label>
                        <select name="type" required :value="editItem?.type" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="CM">CM</option>
                            <option value="TD">TD</option>
                            <option value="TP">TP</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Semestre *</label>
                        <select name="semestre" required :value="editItem?.semestre" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                        </select>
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
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Groupe</label>
                        <select name="groupe_id" :value="editItem?.groupe_id ?? ''" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="">Aucun</option>
                            @foreach ($groupes as $g)
                                <option value="{{ $g->id }}">{{ $g->code }} — {{ $g->nom }}</option>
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
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Vol. horaire *</label>
                            <input type="number" name="volume_horaire" required min="1" :value="editItem?.volume_horaire" class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">ECTS *</label>
                            <input type="number" name="ects" required min="1" :value="editItem?.ects" class="w-full rounded-lg border-slate-300 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Enseignant</label>
                        <input type="text" name="enseignant" :value="editItem?.enseignant ?? ''" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Co-enseignant</label>
                        <input type="text" name="co_enseignant" :value="editItem?.co_enseignant ?? ''" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" @click="editItem = null" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
