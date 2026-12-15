<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Groupe;

class GroupeController extends Controller {
    public function index() {
        $groupes = Groupe::with('entite')->orderBy('nom')->get();
        return response()->json(['success' => true, 'data' => $groupes]);
    }
}