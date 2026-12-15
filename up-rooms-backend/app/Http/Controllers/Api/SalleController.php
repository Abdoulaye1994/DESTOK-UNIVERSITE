<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index(Request $request)
    {
        $query = Salle::with('entite');

        if ($request->has('entite_id')) {
            $query->where('entite_id', $request->entite_id);
        }
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->has('capacite_min')) {
            $query->where('capacite', '>=', $request->capacite_min);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    public function show($code)
    {
        $salle = Salle::with(['entite', 'equipements', 'plannings.cours'])->where('code', $code)->firstOrFail();
        return response()->json(['success' => true, 'data' => $salle]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:salles',
            'nom' => 'required|string',
            'type' => 'required|in:Amphi,TD,TP,Labo,Info,Conférence',
            'capacite' => 'required|integer|min:1',
            'entite_id' => 'nullable|exists:entites,id',
            'batiment' => 'required|string',
            'etage' => 'integer|min:0',
            'gps' => 'nullable|string',
            'statut' => 'in:libre,reservee,occupee,maintenance',
        ]);

        $salle = Salle::create($validated);
        return response()->json(['success' => true, 'data' => $salle], 201);
    }

    public function update(Request $request, $id)
    {
        $salle = Salle::findOrFail($id);
        $salle->update($request->all());
        return response()->json(['success' => true, 'data' => $salle]);
    }

    public function destroy($id)
    {
        Salle::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Salle supprimée']);
    }
}