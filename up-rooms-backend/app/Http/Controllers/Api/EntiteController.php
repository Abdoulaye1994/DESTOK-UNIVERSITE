<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Entite;

class EntiteController extends Controller
{
    public function index()
    {
        // On récupère les 11 entités
        $entites = Entite::orderBy('code')->get();

        return response()->json([
            'success' => true,
            'data' => $entites
        ]);
    }
}