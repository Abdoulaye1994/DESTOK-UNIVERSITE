<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Planning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class PlanningController extends Controller
{
    /**
     * GET /api/plannings
     */
    public function index(Request $request)
    {
        try {
            $plannings = Planning::with(['cours.entite', 'salle', 'groupe'])
                ->orderBy('jour')
                ->orderBy('heure_debut')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $plannings,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/plannings/generate
     * Lance la génération automatique du planning
     */
    public function generate(Request $request)
    {
        try {
            // Lance la commande artisan planning:generate
            Artisan::call('planning:generate');

            // Compte les séances générées
            $count = Planning::count();

            return response()->json([
                'success' => true,
                'message' => "Planning généré avec succès : $count séances programmées.",
                'count' => $count,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}