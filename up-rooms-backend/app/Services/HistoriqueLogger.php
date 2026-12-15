<?php

namespace App\Services;

use App\Models\Historique;
use Illuminate\Support\Facades\Auth;

class HistoriqueLogger
{
    public function log(
        string $action,
        string $entiteConcernee,
        ?int $entiteId = null,
        ?string $description = null,
        ?int $userId = null,
    ): Historique {
        return Historique::create([
            'action' => $action,
            'entite_concernee' => $entiteConcernee,
            'entite_id' => $entiteId,
            'description' => $description,
            'user_id' => $userId ?? Auth::id(),
        ]);
    }
}
