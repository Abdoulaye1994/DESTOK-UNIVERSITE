<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipement;
use App\Models\Salle;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipementController extends Controller
{
    public function __construct(public HistoriqueLogger $logger) {}

    public function index(Request $request): View
    {
        $query = Equipement::with('salle');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('nom', 'like', "%{$search}%");
        }

        if ($request->filled('salle_id')) {
            $query->where('salle_id', $request->integer('salle_id'));
        }

        if ($request->filled('etat')) {
            $query->where('etat', $request->string('etat')->toString());
        }

        $equipements = $query->orderBy('nom')->paginate(15)->withQueryString();
        $salles = Salle::orderBy('nom')->get();

        return view('admin.equipements.index', compact('equipements', 'salles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'salle_id' => ['required', 'exists:salles,id'],
            'nom' => ['required', 'string', 'max:255'],
            'etat' => ['required', Rule::in(['bon', 'usage', 'maintenance', 'hs'])],
            'derniere_maintenance' => ['nullable', 'date'],
        ]);

        $equipement = Equipement::create($validated);

        $this->logger->log('Création', 'Équipement', $equipement->id, "Équipement « {$equipement->nom} » ajouté ({$equipement->etat}).");

        return redirect()->route('admin.equipements.index')
            ->with('status', "Équipement « {$equipement->nom} » ajouté.");
    }

    public function update(Request $request, Equipement $equipement): RedirectResponse
    {
        $validated = $request->validate([
            'salle_id' => ['required', 'exists:salles,id'],
            'nom' => ['required', 'string', 'max:255'],
            'etat' => ['required', Rule::in(['bon', 'usage', 'maintenance', 'hs'])],
            'derniere_maintenance' => ['nullable', 'date'],
        ]);

        $equipement->update($validated);

        $this->logger->log('Modification', 'Équipement', $equipement->id, "Équipement « {$equipement->nom} » mis à jour ({$equipement->etat}).");

        return redirect()->route('admin.equipements.index')
            ->with('status', "Équipement « {$equipement->nom} » mis à jour.");
    }

    public function destroy(Equipement $equipement): RedirectResponse
    {
        $label = $equipement->nom;
        $id = $equipement->id;
        $equipement->delete();

        $this->logger->log('Suppression', 'Équipement', $id, "Équipement « {$label} » supprimé.");

        return redirect()->route('admin.equipements.index')
            ->with('status', "Équipement « {$label} » supprimé.");
    }
}
