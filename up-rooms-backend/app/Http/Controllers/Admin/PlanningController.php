<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Entite;
use App\Models\Groupe;
use App\Models\Planning;
use App\Models\Salle;
use App\Services\ConflictDetector;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlanningController extends Controller
{
    public function __construct(
        public HistoriqueLogger $logger,
        public ConflictDetector $conflictDetector,
    ) {}

    public function index(Request $request): View
    {
        $query = Planning::with(['cours.entite', 'salle', 'groupe']);

        if ($request->filled('entite_id')) {
            $entiteId = $request->integer('entite_id');
            $query->whereHas('cours', fn ($q) => $q->where('entite_id', $entiteId));
        }

        if ($request->filled('salle_id')) {
            $query->where('salle_id', $request->integer('salle_id'));
        }

        if ($request->filled('jour')) {
            $query->where('jour', $request->string('jour')->toString());
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->string('statut')->toString());
        }

        $plannings = $query
            ->orderByRaw("CASE jour WHEN 'Lundi' THEN 1 WHEN 'Mardi' THEN 2 WHEN 'Mercredi' THEN 3 WHEN 'Jeudi' THEN 4 WHEN 'Vendredi' THEN 5 WHEN 'Samedi' THEN 6 ELSE 7 END")
            ->orderBy('heure_debut')
            ->paginate(20)
            ->withQueryString();

        $entites = Entite::orderBy('code')->get();
        $salles = Salle::orderBy('nom')->get();
        $cours = Cours::with('entite')->orderBy('code')->get();
        $groupes = Groupe::with('entite')->orderBy('nom')->get();

        return view('admin.plannings.index', compact('plannings', 'entites', 'salles', 'cours', 'groupes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cours_id' => ['required', 'exists:cours,id'],
            'salle_id' => ['required', 'exists:salles,id'],
            'groupe_id' => ['required', 'exists:groupes,id'],
            'jour' => ['required', Rule::in(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'])],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'semaine' => ['required', 'string', 'max:20'],
            'statut' => ['required', Rule::in(['planifie', 'annule', 'termine'])],
        ]);

        $validated['plage'] = (int) substr($validated['heure_debut'], 0, 2) < 14 ? 'P1' : 'P2';

        $planning = Planning::create($validated);

        $scan = $this->conflictDetector->scan();

        $this->logger->log(
            'Création',
            'Planning',
            $planning->id,
            "Séance planifiée le {$planning->jour} ({$planning->heure_debut}-{$planning->heure_fin})."
        );

        $msg = 'Séance ajoutée au planning.';
        if ($scan['created'] > 0) {
            $msg .= " Attention : {$scan['created']} conflit(s) détecté(s).";
        }

        return redirect()->route('admin.plannings.index')->with('status', $msg);
    }

    public function update(Request $request, Planning $planning): RedirectResponse
    {
        $validated = $request->validate([
            'cours_id' => ['required', 'exists:cours,id'],
            'salle_id' => ['required', 'exists:salles,id'],
            'groupe_id' => ['required', 'exists:groupes,id'],
            'jour' => ['required', Rule::in(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'])],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'semaine' => ['required', 'string', 'max:20'],
            'statut' => ['required', Rule::in(['planifie', 'annule', 'termine'])],
        ]);

        $validated['plage'] = (int) substr($validated['heure_debut'], 0, 2) < 14 ? 'P1' : 'P2';

        $planning->update($validated);
        $this->conflictDetector->scan();

        $this->logger->log('Modification', 'Planning', $planning->id, "Séance #{$planning->id} mise à jour ({$planning->statut}).");

        return redirect()->route('admin.plannings.index')
            ->with('status', 'Séance mise à jour.');
    }

    public function destroy(Planning $planning): RedirectResponse
    {
        $id = $planning->id;
        $planning->delete();

        $this->logger->log('Suppression', 'Planning', $id, "Séance #{$id} supprimée.");

        return redirect()->route('admin.plannings.index')
            ->with('status', 'Séance supprimée du planning.');
    }

    public function generate(): RedirectResponse
    {
        Artisan::call('planning:generate');
        $count = Planning::count();
        $scan = $this->conflictDetector->scan();

        $this->logger->log(
            'Génération automatique',
            'Planning',
            null,
            "Planning régénéré automatiquement : {$count} séances programmées, {$scan['total_open']} conflit(s) ouvert(s)."
        );

        return redirect()->route('admin.plannings.index')
            ->with('status', "Planning généré avec succès : {$count} séances programmées ({$scan['total_open']} conflit(s) détecté(s)).");
    }
}
