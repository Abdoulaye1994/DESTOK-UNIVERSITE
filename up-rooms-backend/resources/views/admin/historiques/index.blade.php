<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">Journal d'Audit & Historique</h2>
            <p class="text-xs text-slate-500 mt-0.5">Traçabilité complète des opérations effectuées depuis le panneau d'administration.</p>
        </div>
        <form method="POST" action="{{ route('admin.historiques.clear') }}" onsubmit="return confirm('Vider intégralement le journal d\'historique ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3.5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold shadow-sm transition">
                Vider l'historique
            </button>
        </form>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <form method="GET" action="{{ route('admin.historiques.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Action, description..." class="rounded-lg border-slate-300 text-sm">
            <select name="entite_concernee" class="rounded-lg border-slate-300 text-sm">
                <option value="">Toutes les ressources</option>
                @foreach ($entitesConcernees as $ec)
                    <option value="{{ $ec }}" @selected(request('entite_concernee') === $ec)>{{ $ec }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold">Filtrer</button>
                <a href="{{ route('admin.historiques.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Date</th>
                            <th class="px-4 py-3 text-left font-semibold">Action</th>
                            <th class="px-4 py-3 text-left font-semibold">Ressource</th>
                            <th class="px-4 py-3 text-left font-semibold">Description</th>
                            <th class="px-4 py-3 text-left font-semibold">Auteur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($historiques as $h)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $h->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 text-xs font-semibold">{{ $h->action }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-700">{{ $h->entite_concernee }} @if ($h->entite_id) #{{ $h->entite_id }} @endif</td>
                                <td class="px-4 py-3 text-xs text-slate-700">{{ $h->description }}</td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-800">{{ $h->user?->name ?? 'Système' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-500">Aucune entrée dans le journal.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $historiques->links() }}</div>
        </div>
    </div>
</x-app-layout>
