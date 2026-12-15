<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Generation;
use Illuminate\Http\Request;

class IaGenerationController extends Controller
{
    /**
     * POST /api/ia/generate
     * Body: { entite_id?, periode, parametres }
     * Lance une génération (asynchrone simulée)
     */
    public function generate(Request $request)
    {
        $request->validate([
            'periode' => 'required|string',
            'entite_id' => 'nullable|exists:entites,id',
            'parametres' => 'nullable|array',
        ]);

        $gen = Generation::create([
            'user_id' => $request->user()->id,
            'entite_id' => $request->entite_id,
            'statut' => 'en_cours',
            'periode' => $request->periode,
            'parametres' => $request->parametres ?? [],
            'debut_le' => now(),
        ]);

        // TODO: dispatch(new GeneratePlanningJob($gen->id));

        return response()->json([
            'success' => true,
            'data' => $gen,
            'message' => 'Génération lancée. Utilisez /generations/{id} pour suivre la progression.',
        ], 202);
    }

    /**
     * GET /api/ia/generations/{id}
     */
    public function show($id, Request $request)
    {
        $gen = Generation::where('user_id', $request->user()->id)
            ->findOrFail($id);

        // Simulation de progression (à remplacer par un vrai job)
        if ($gen->statut === 'en_cours') {
            $gen->update([
                'progress' => min(100, $gen->progress + 25),
                'logs' => array_merge($gen->logs ?? [], [
                    ['timestamp' => now()->toTimeString(), 'text' => 'Analyse en cours...'],
                ]),
            ]);

            if ($gen->progress >= 100) {
                $gen->update([
                    'statut' => 'termine',
                    'fin_le' => now(),
                    'creneaux_crees' => 28,
                    'conflits_detectes' => 2,
                    'taux_occupation' => 94,
                ]);
            }
        }

        return response()->json(['success' => true, 'data' => $gen]);
    }

    /**
     * GET /api/ia/generations
     */
    public function index(Request $request)
    {
        $gens = Generation::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json(['success' => true, 'data' => $gens]);
    }
}