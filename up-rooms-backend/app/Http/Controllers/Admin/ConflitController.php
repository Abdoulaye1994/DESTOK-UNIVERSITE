<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conflit;
use App\Models\Salle;
use App\Services\ConflictDetector;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ConflitController extends Controller
{
    public function __construct(
        public HistoriqueLogger $logger,
        public ConflictDetector $conflictDetector,
    ) {}

    public function index(Request $request): View
    {
        $query = Conflit::with(['salle', 'planning1.cours', 'planning2.cours', 'resolPar']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->string('statut')->toString());
        }

        if ($request->filled('severite')) {
            $query->where('severite', $request->string('severite')->toString());
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        $conflits = $query->latest()->paginate(15)->withQueryString();
        $salles = Salle::orderBy('nom')->get();

        $counts = [
            'ouvert' => Conflit::where('statut', 'ouvert')->count(),
            'resolu' => Conflit::where('statut', 'resolu')->count(),
            'ignore' => Conflit::where('statut', 'ignore')->count(),
            'critique' => Conflit::where('statut', 'ouvert')->where('severite', 'critique')->count(),
        ];

        return view('admin.conflits.index', compact('conflits', 'salles', 'counts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['double_reservation', 'capacite', 'enseignant', 'equipement', 'pause'])],
            'severite' => ['required', Rule::in(['critique', 'souple'])],
            'salle_id' => ['nullable', 'exists:salles,id'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        do {
            $reference = 'C-'.strtoupper(Str::random(5));
        } while (Conflit::where('reference', $reference)->exists());

        $conflit = Conflit::create([
            ...$validated,
            'reference' => $reference,
            'statut' => 'ouvert',
        ]);

        $this->logger->log('Signalement', 'Conflit', $conflit->id, "Conflit {$conflit->reference} ({$conflit->type}) signalé.");

        return redirect()->route('admin.conflits.index')
            ->with('status', "Conflit {$conflit->reference} enregistré.");
    }

    public function scan(): RedirectResponse
    {
        $result = $this->conflictDetector->scan();

        $this->logger->log(
            'Analyse conflits',
            'Conflit',
            null,
            "Analyse lancée : {$result['created']} nouveau(x) conflit(s), {$result['total_open']} ouvert(s) au total."
        );

        return redirect()->route('admin.conflits.index')
            ->with('status', "Analyse terminée : {$result['created']} nouveau(x) conflit(s) détecté(s) ({$result['total_open']} ouvert(s) au total).");
    }

    public function resolve(Conflit $conflit): RedirectResponse
    {
        $conflit->update([
            'statut' => 'resolu',
            'resolu_par' => Auth::id(),
            'resolu_le' => now(),
        ]);

        if ($conflit->salle && $conflit->salle->statut === 'conflit') {
            $remaining = Conflit::where('salle_id', $conflit->salle_id)
                ->where('statut', 'ouvert')
                ->exists();
            if (! $remaining) {
                $conflit->salle->update(['statut' => 'libre']);
            }
        }

        $this->logger->log('Résolution', 'Conflit', $conflit->id, "Conflit {$conflit->reference} marqué comme résolu.");

        return back()->with('status', "Conflit {$conflit->reference} résolu.");
    }

    public function ignore(Conflit $conflit): RedirectResponse
    {
        $conflit->update([
            'statut' => 'ignore',
            'resolu_par' => Auth::id(),
            'resolu_le' => now(),
        ]);

        $this->logger->log('Ignoré', 'Conflit', $conflit->id, "Conflit {$conflit->reference} ignoré.");

        return back()->with('status', "Conflit {$conflit->reference} ignoré.");
    }

    public function reopen(Conflit $conflit): RedirectResponse
    {
        $conflit->update([
            'statut' => 'ouvert',
            'resolu_par' => null,
            'resolu_le' => null,
        ]);

        $this->logger->log('Réouverture', 'Conflit', $conflit->id, "Conflit {$conflit->reference} réouvert.");

        return back()->with('status', "Conflit {$conflit->reference} réouvert.");
    }

    public function destroy(Conflit $conflit): RedirectResponse
    {
        $ref = $conflit->reference;
        $id = $conflit->id;
        $conflit->delete();

        $this->logger->log('Suppression', 'Conflit', $id, "Conflit {$ref} supprimé.");

        return redirect()->route('admin.conflits.index')
            ->with('status', "Conflit {$ref} supprimé.");
    }
}
