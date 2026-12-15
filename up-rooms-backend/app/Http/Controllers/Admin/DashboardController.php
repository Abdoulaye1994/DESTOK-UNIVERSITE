<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conflit;
use App\Models\Conversation;
use App\Models\Cours;
use App\Models\Entite;
use App\Models\Equipement;
use App\Models\Generation;
use App\Models\Groupe;
use App\Models\Historique;
use App\Models\Planning;
use App\Models\Salle;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSalles = Salle::count();
        $sallesParStatut = Salle::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $sallesLibres = (int) ($sallesParStatut['libre'] ?? 0);
        $sallesOccupees = (int) ($sallesParStatut['occupee'] ?? 0);
        $sallesReservees = (int) ($sallesParStatut['reservee'] ?? 0);
        $sallesMaintenance = (int) ($sallesParStatut['maintenance'] ?? 0);
        $sallesConflit = (int) ($sallesParStatut['conflit'] ?? 0);

        $totalCapacite = (int) Salle::sum('capacite');
        $totalEffectif = (int) Groupe::sum('effectif');
        $totalPlannings = Planning::count();
        $planningsActifs = Planning::where('statut', 'planifie')->count();
        $sallesUtilisees = Planning::where('statut', 'planifie')->distinct('salle_id')->count('salle_id');
        $tauxOccupation = $totalSalles > 0 ? (int) round(($sallesUtilisees / $totalSalles) * 100) : 0;

        $stats = [
            'salles' => $totalSalles,
            'salles_libres' => $sallesLibres,
            'salles_occupees' => $sallesOccupees,
            'salles_reservees' => $sallesReservees,
            'salles_maintenance' => $sallesMaintenance,
            'salles_conflit' => $sallesConflit,
            'capacite_totale' => $totalCapacite,
            'entites' => Entite::count(),
            'groupes' => Groupe::count(),
            'effectif_total' => $totalEffectif,
            'cours' => Cours::count(),
            'plannings' => $totalPlannings,
            'plannings_actifs' => $planningsActifs,
            'taux_occupation' => $tauxOccupation,
            'conflits_ouverts' => Conflit::where('statut', 'ouvert')->count(),
            'conflits_critiques' => Conflit::where('statut', 'ouvert')->where('severite', 'critique')->count(),
            'equipements_alertes' => Equipement::whereIn('etat', ['maintenance', 'hs'])->count(),
            'utilisateurs' => User::count(),
            'conversations_ia' => Conversation::count(),
            'generations_ia' => Generation::count(),
        ];

        $entites = Entite::withCount(['salles', 'groupes', 'cours'])
            ->orderBy('code')
            ->get();

        $conflitsRecents = Conflit::with(['salle', 'planning1.cours'])
            ->where('statut', 'ouvert')
            ->latest()
            ->limit(5)
            ->get();

        $historiquesRecents = Historique::with('user')
            ->latest()
            ->limit(8)
            ->get();

        $generationsRecentes = Generation::with(['user', 'entite'])
            ->latest()
            ->limit(5)
            ->get();

        $planningsRecents = Planning::with(['cours.entite', 'salle', 'groupe'])
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'stats',
            'entites',
            'conflitsRecents',
            'historiquesRecents',
            'generationsRecentes',
            'planningsRecents',
        ));
    }
}
