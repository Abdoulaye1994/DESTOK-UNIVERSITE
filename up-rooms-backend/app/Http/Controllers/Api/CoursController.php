<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    public function index(Request $request)
    {
        // On charge les relations pour que Flutter ait le code de l'entité et sa couleur
        $query = Cours::with(['entite', 'groupe']);

        if ($request->has('entite_id')) {
            $query->where('entite_id', $request->entite_id);
        }
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        if ($request->has('semestre')) {
            $query->where('semestre', $request->semestre);
        }

        // On tri par code pour que l'affichage soit propre
        $query->orderBy('code');

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    public function show($code)
    {
        $cours = Cours::with(['entite', 'groupe', 'plannings.salle'])
            ->where('code', $code)
            ->firstOrFail();
            
        return response()->json(['success' => true, 'data' => $cours]);
    }
}