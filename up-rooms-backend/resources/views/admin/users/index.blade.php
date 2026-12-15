<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Utilisateurs & Rôles</h2>
            <p class="text-xs text-slate-500 mt-0.5">Contrôlez les comptes API Flutter et les accès au panneau d'administration (Admin / Chef).</p>
        </div>
        <button type="button" x-data @click="$dispatch('open-user-create')" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
            + Nouvel utilisateur
        </button>
    </x-slot>

    <div x-data="{ showCreate: false, editItem: null }" @open-user-create.window="showCreate = true" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach (['admin' => 'Administrateurs', 'chef' => 'Chefs de service', 'enseignant' => 'Enseignants', 'etudiant' => 'Étudiants'] as $roleKey => $roleLabel)
                <div class="bg-white rounded-xl border border-slate-200 p-4">
                    <div class="text-xs font-semibold text-slate-500 uppercase">{{ $roleLabel }}</div>
                    <div class="text-2xl font-bold text-slate-900 mt-1">{{ $roleCounts[$roleKey] ?? 0 }}</div>
                </div>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou email..." class="rounded-lg border-slate-300 text-sm">
            <select name="role" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les rôles</option>
                <option value="admin" @selected(request('role') === 'admin')>Administrateur</option>
                <option value="chef" @selected(request('role') === 'chef')>Chef de service</option>
                <option value="enseignant" @selected(request('role') === 'enseignant')>Enseignant</option>
                <option value="etudiant" @selected(request('role') === 'etudiant')>Étudiant</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold">Filtrer</button>
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Utilisateur</th>
                            <th class="px-4 py-3 text-left font-semibold">Rôle</th>
                            <th class="px-4 py-3 text-left font-semibold">Accès Dashboard</th>
                            <th class="px-4 py-3 text-left font-semibold">Créé le</th>
                            <th class="px-4 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $u)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $u->name }} @if ($u->id === Auth::id()) <span class="text-xs text-emerald-600">(Vous)</span> @endif</div>
                                    <div class="text-xs text-slate-500">{{ $u->email }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ match($u->role) {
                                        'admin' => 'bg-purple-100 text-purple-800',
                                        'chef' => 'bg-emerald-100 text-emerald-800',
                                        'enseignant' => 'bg-blue-100 text-blue-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    } }}">
                                        {{ $u->roleLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    @if ($u->canAccessDashboard())
                                        <span class="text-emerald-700 font-semibold">Autorisé</span>
                                    @else
                                        <span class="text-slate-400">API / Mobile uniquement</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-500">{{ $u->created_at?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3.5 text-right space-x-2">
                                    <button type="button" @click="editItem = {{ \Illuminate\Support\Js::from([
                                        'id' => $u->id,
                                        'name' => $u->name,
                                        'email' => $u->email,
                                        'role' => $u->role,
                                    ]) }}" class="text-xs font-semibold text-emerald-700">Modifier</button>
                                    @if ($u->id !== Auth::id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Supprimer ce compte ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-600">Supprimer</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-500">Aucun utilisateur trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $users->links() }}</div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div @click.away="showCreate = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Créer un utilisateur</h3>
                    <button type="button" @click="showCreate = false" class="text-slate-400">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom complet *</label>
                        <input type="text" name="name" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rôle *</label>
                        <select name="role" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="admin">Administrateur</option>
                            <option value="chef">Chef de service</option>
                            <option value="enseignant">Enseignant</option>
                            <option value="etudiant">Étudiant</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Mot de passe (min. 8 car.) *</label>
                        <input type="password" name="password" required minlength="8" class="w-full rounded-lg border-slate-300 text-sm">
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
                    <h3 class="text-lg font-bold text-slate-900">Modifier l'utilisateur</h3>
                    <button type="button" @click="editItem = null" class="text-slate-400">✕</button>
                </div>
                <form method="POST" :action="'{{ url('/admin/utilisateurs') }}/' + (editItem ? editItem.id : '')" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nom complet *</label>
                        <input type="text" name="name" required :value="editItem?.name" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" required :value="editItem?.email" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rôle *</label>
                        <select name="role" required :value="editItem?.role" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="admin">Administrateur</option>
                            <option value="chef">Chef de service</option>
                            <option value="enseignant">Enseignant</option>
                            <option value="etudiant">Étudiant</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nouveau mot de passe (laisser vide pour conserver)</label>
                        <input type="password" name="password" minlength="8" class="w-full rounded-lg border-slate-300 text-sm">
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
