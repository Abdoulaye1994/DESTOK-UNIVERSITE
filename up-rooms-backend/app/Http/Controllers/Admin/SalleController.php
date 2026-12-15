<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entite;
use App\Models\Salle;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalleController extends Controller
{
    public function __construct(public HistoriqueLogger $logger) {}

    public function index(Request $request): View
    {
        $query = Salle::with('entite')->withCount(['equipements', 'plannings']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('batiment', 'like', "%{$search}%");
            });
        }

        if ($request->filled('entite_id')) {
            $query->where('entite_id', $request->integer('entite_id'));
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->string('statut')->toString());
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        $salles = $query->orderBy('nom')->paginate(15)->withQueryString();
        $entites = Entite::orderBy('code')->get();

        $statutCounts = Salle::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('admin.salles.index', compact('salles', 'entites', 'statutCounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:salles,code'],
            'nom' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['Amphi', 'TD', 'TP', 'Labo', 'Info', 'Conférence'])],
            'capacite' => ['required', 'integer', 'min:1', 'max:5000'],
            'entite_id' => ['nullable', 'exists:entites,id'],
            'batiment' => ['required', 'string', 'max:255'],
            'etage' => ['required', 'integer', 'min:0', 'max:20'],
            'gps' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', Rule::in(['libre', 'reservee', 'occupee', 'maintenance', 'conflit'])],
        ]);

        $salle = Salle::create($validated);

        $this->logger->log('Création', 'Salle', $salle->id, "Salle {$salle->code} ({$salle->nom}) ajoutée.");

        return redirect()->route('admin.salles.index')
            ->with('status', "Salle « {$salle->nom} » créée avec succès.");
    }

    public function update(Request $request, Salle $salle): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('salles', 'code')->ignore($salle->id)],
            'nom' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['Amphi', 'TD', 'TP', 'Labo', 'Info', 'Conférence'])],
            'capacite' => ['required', 'integer', 'min:1', 'max:5000'],
            'entite_id' => ['nullable', 'exists:entites,id'],
            'batiment' => ['required', 'string', 'max:255'],
            'etage' => ['required', 'integer', 'min:0', 'max:20'],
            'gps' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', Rule::in(['libre', 'reservee', 'occupee', 'maintenance', 'conflit'])],
        ]);

        $salle->update($validated);

        $this->logger->log('Modification', 'Salle', $salle->id, "Salle {$salle->code} ({$salle->nom}) mise à jour.");

        return redirect()->route('admin.salles.index')
            ->with('status', "Salle « {$salle->nom} » mise à jour.");
    }

    public function updateStatus(Request $request, Salle $salle): RedirectResponse
    {
        $validated = $request->validate([
            'statut' => ['required', Rule::in(['libre', 'reservee', 'occupee', 'maintenance', 'conflit'])],
        ]);

        $ancien = $salle->statut;
        $salle->update(['statut' => $validated['statut']]);

        $this->logger->log(
            'Changement de statut',
            'Salle',
            $salle->id,
            "Salle {$salle->code} : statut changé de {$ancien} vers {$salle->statut}."
        );

        return back()->with('status', "Statut de la salle {$salle->code} mis à jour ({$salle->statut}).");
    }

    public function destroy(Salle $salle): RedirectResponse
    {
        $label = "{$salle->code} ({$salle->nom})";
        $id = $salle->id;
        $salle->delete();

        $this->logger->log('Suppression', 'Salle', $id, "Salle {$label} supprimée.");

        return redirect()->route('admin.salles.index')
            ->with('status', "Salle « {$label} » supprimée.");
    }
}
