<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Historique;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoriqueController extends Controller
{
    public function index(Request $request): View
    {
        $query = Historique::with('user');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('entite_concernee', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('entite_concernee')) {
            $query->where('entite_concernee', $request->string('entite_concernee')->toString());
        }

        $historiques = $query->latest()->paginate(25)->withQueryString();
        $entitesConcernees = Historique::select('entite_concernee')
            ->distinct()
            ->orderBy('entite_concernee')
            ->pluck('entite_concernee');

        return view('admin.historiques.index', compact('historiques', 'entitesConcernees'));
    }

    public function clear(): RedirectResponse
    {
        Historique::query()->delete();

        return redirect()->route('admin.historiques.index')
            ->with('status', 'Journal d\'historique vidé.');
    }
}
