<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Entite;
use App\Models\Generation;
use App\Models\Planning;
use App\Models\Salle;
use App\Services\ConflictDetector;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class IaControlController extends Controller
{
    public function __construct(
        public HistoriqueLogger $logger,
        public ConflictDetector $conflictDetector,
    ) {}

    public function index(Request $request): View
    {
        $conversations = Conversation::with('user')
            ->withCount('messages')
            ->latest()
            ->paginate(10, ['*'], 'conv_page')
            ->withQueryString();

        $generations = Generation::with(['user', 'entite'])
            ->latest()
            ->paginate(10, ['*'], 'gen_page')
            ->withQueryString();

        $selectedConversation = null;
        if ($request->filled('conversation')) {
            $selectedConversation = Conversation::with(['user', 'messages'])
                ->find($request->integer('conversation'));
        }

        $entites = Entite::orderBy('code')->get();
        $deepseekConfigured = ! empty(config('services.deepseek.key'));

        return view('admin.ia.index', compact(
            'conversations',
            'generations',
            'selectedConversation',
            'entites',
            'deepseekConfigured',
        ));
    }

    public function launchGeneration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'periode' => ['required', 'string', 'max:50'],
            'entite_id' => ['nullable', 'exists:entites,id'],
        ]);

        $debut = now();
        Artisan::call('planning:generate');
        $creneaux = Planning::count();
        $scan = $this->conflictDetector->scan();

        $totalSalles = max(1, Salle::count());
        $sallesUtilisees = Planning::distinct('salle_id')->count('salle_id');
        $taux = (int) round(($sallesUtilisees / $totalSalles) * 100);

        $generation = Generation::create([
            'user_id' => Auth::id(),
            'entite_id' => $validated['entite_id'] ?? null,
            'statut' => 'termine',
            'periode' => $validated['periode'],
            'progress' => 100,
            'creneaux_crees' => $creneaux,
            'conflits_detectes' => $scan['total_open'],
            'taux_occupation' => $taux,
            'parametres' => ['source' => 'dashboard_admin'],
            'logs' => [
                ['timestamp' => $debut->toTimeString(), 'text' => 'Démarrage de la génération depuis le dashboard.'],
                ['timestamp' => now()->toTimeString(), 'text' => "{$creneaux} créneaux créés, {$scan['total_open']} conflit(s) détecté(s)."],
            ],
            'debut_le' => $debut,
            'fin_le' => now(),
        ]);

        $this->logger->log(
            'Génération IA',
            'Génération',
            $generation->id,
            "Génération {$generation->periode} terminée ({$creneaux} créneaux, taux {$taux}%)."
        );

        return redirect()->route('admin.ia.index')
            ->with('status', "Génération « {$generation->periode} » terminée : {$creneaux} séances créées, taux d'occupation {$taux}%.");
    }

    public function destroyConversation(Conversation $conversation): RedirectResponse
    {
        $titre = $conversation->titre;
        $id = $conversation->id;
        $conversation->delete();

        $this->logger->log('Suppression', 'Conversation IA', $id, "Conversation « {$titre} » supprimée.");

        return redirect()->route('admin.ia.index')
            ->with('status', 'Conversation supprimée.');
    }
}
