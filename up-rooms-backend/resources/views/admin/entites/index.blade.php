<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Entités Universitaires</h2>
            <p class="text-xs text-slate-500 mt-0.5">Facultés, instituts et écoles doctorales de l'Université de Parakou.</p>
        </div>
        <button type="button" x-data @click="$dispatch('open-entite-create')" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
            + Nouvelle entité
        </button>
    </x-slot>

    <div x-data="{ showCreate: false, editItem: null }" @open-entite-create.window="showCreate = true" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($entites as $entite)
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="h-2" style="background-color: {{ $entite->couleur }}"></div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold text-white" style="background-color: {{ $entite->couleur }}">{{ $entite->code }}</span>
                                <span class="text-xs text-slate-500 capitalize">{{ $entite->type === 'ecoleDoctorale' ? 'École doctorale' : ucfirst($entite->type) }}</span>
                            </div>
                            <h3 class="mt-3 font-semibold text-slate-900">{{ $entite->nom }}</h3>
                            <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                                <div class="p-2 rounded-lg bg-slate-50">
                                    <div class="text-lg font-bold text-slate-900">{{ $entite->salles_count }}</div>
                                    <div class="text-[11px] text-slate-500">Salles</div>
                                </div>
                                <div class="p-2 rounded-lg bg-slate-50">
                                    <div class="text-lg font-bold text-slate-900">{{ $entite->groupes_count }}</div>
                                    <div class="text-[11px] text-slate-500">Groupes</div>
                                </div>
                                <div class="p-2 rounded-lg bg-slate-50">
                                    <div class="text-lg font-bold text-slate-900">{{ $entite->cours_count }}</div>
                                    <div class="text-[11px] text-slate-500">Cours</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end gap-3">
                            <button type="button" @click="editItem = {{ \Illuminate\Support\Js::from($entite) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Modifier</button>
                            <form method="POST" action="{{ route('admin.entites.destroy', $entite) }}" onsubmit="return confirm('Supprimer cette entité et ses groupes/cours associés ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">
                    Aucune entité trouvée.
                </div>
            @endforelse
        </div>

        <!-- Create Modal -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showCreate = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Nouvelle entité</h3>
                    <button type="button" @click="showCreate = false" class="text-slate-400">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.entites.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Code *</label>
                        <input type="text" name="code" required placeholder="FLASH" class="w-full rounded-lg border-slate-300 text-sm uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom complet *</label>
                        <input type="text" name="nom" required placeholder="Faculté des Lettres, Arts et Sciences Humaines" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Type *</label>
                            <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="faculte">Faculté</option>
                                <option value="institut">Institut</option>
                                <option value="ecoleDoctorale">École doctorale</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Couleur *</label>
                            <input type="color" name="couleur" value="#0B6E4F" class="w-full h-10 rounded-lg border-slate-300">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold">Annuler</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Créer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="editItem !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="editItem = null" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Modifier l'entité</h3>
                    <button type="button" @click="editItem = null" class="text-slate-400">✕</button>
                </div>
                <form method="POST" :action="'{{ url('/admin/entites') }}/' + (editItem ? editItem.id : '')" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Code *</label>
                        <input type="text" name="code" required :value="editItem?.code" class="w-full rounded-lg border-slate-300 text-sm uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom complet *</label>
                        <input type="text" name="nom" required :value="editItem?.nom" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Type *</label>
                            <select name="type" required :value="editItem?.type" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="faculte">Faculté</option>
                                <option value="institut">Institut</option>
                                <option value="ecoleDoctorale">École doctorale</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Couleur *</label>
                            <input type="color" name="couleur" :value="editItem?.couleur ?? '#0B6E4F'" class="w-full h-10 rounded-lg border-slate-300">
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
